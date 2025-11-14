<?php

namespace app\modules\story\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\modules\story\models\StoryForm;
use yii\httpclient\Client;

/**
 * Основной контроллер модуля Story
 */
class DefaultController extends Controller
{
    /**
     * Отображение формы генерации сказки
     */
    public function actionIndex()
    {
        $model = new StoryForm();
        $model->language = StoryForm::LANGUAGE_RUSSIAN; // Язык по умолчанию

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            return $this->redirect(['generate', 'data' => json_encode($model->toApiFormat())]);
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    /**
     * Генерация сказки через проксирование запроса к Python API
     */
    public function actionGenerate()
    {
        $data = Yii::$app->request->get('data');
        
        if (!$data) {
            Yii::$app->session->setFlash('error', 'Данные запроса не найдены.');
            return $this->redirect(['index']);
        }

        $requestData = json_decode($data, true);
        
        if (!$requestData) {
            Yii::$app->session->setFlash('error', 'Неверный формат данных.');
            return $this->redirect(['index']);
        }

        // Получение URL Python API из конфигурации модуля
        $module = $this->module;
        $apiUrl = rtrim($module->pythonApiUrl, '/') . '/generate_story';

        try {
            // Установка формата ответа для потоковой передачи
            Yii::$app->response->format = Response::FORMAT_RAW;
            Yii::$app->response->headers->set('Content-Type', 'text/html; charset=UTF-8');
            Yii::$app->response->headers->set('Cache-Control', 'no-cache');
            Yii::$app->response->headers->set('X-Accel-Buffering', 'no');

            // Запуск буферизации вывода для немедленной отправки данных
            if (ob_get_level()) {
                ob_end_flush();
            }
            
            // Немедленная отправка заголовка
            $this->renderPartial('generate-header', [
                'age' => $requestData['age'],
                'language' => $requestData['language'],
                'characters' => $requestData['characters'],
            ]);
            
            flush();

            // Выполнение потокового запроса к Python API
            $this->streamFromPythonApi($apiUrl, $requestData);

            // Отправка подвала
            echo $this->renderPartial('generate-footer');
            flush();

            // Завершение приложения без отправки дополнительных заголовков
            Yii::$app->response->isSent = true;
            exit(0);

        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', 'Ошибка при генерации сказки: ' . $e->getMessage());
            return $this->redirect(['index']);
        }
    }

    /**
     * Потоковая передача ответа от Python API
     */
    private function streamFromPythonApi($apiUrl, $requestData)
    {
        $module = $this->module;
        
        // Инициализация cURL для потоковой передачи
        $ch = curl_init($apiUrl);
        
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($requestData),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: text/markdown',
            ],
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_TIMEOUT => $module->timeout,
            CURLOPT_WRITEFUNCTION => function($curl, $data) {
                echo $this->convertMarkdownToHtml($data);
                flush();
                return strlen($data);
            },
        ]);

        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if ($result === false || $httpCode !== 200) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \Exception("Запрос к Python API не удался: " . ($error ?: "HTTP $httpCode"));
        }
        
        curl_close($ch);
    }

    /**
     * Простое преобразование Markdown в HTML
     */
    private function convertMarkdownToHtml($markdown)
    {
        static $buffer = '';
        $buffer .= $markdown;
        
        // Обработка полных строк
        $lines = explode("\n", $buffer);
        $lastLine = array_pop($lines);
        $buffer = $lastLine;
        
        $html = '';
        foreach ($lines as $line) {
            $html .= $this->convertMarkdownLine($line) . "\n";
        }
        
        return $html;
    }

    /**
     * Преобразование одной строки Markdown в HTML
     */
    private function convertMarkdownLine($line)
    {
        // Заголовки
        if (preg_match('/^# (.+)$/', $line, $matches)) {
            return '<h1>' . htmlspecialchars($matches[1]) . '</h1>';
        }
        if (preg_match('/^## (.+)$/', $line, $matches)) {
            return '<h2>' . htmlspecialchars($matches[1]) . '</h2>';
        }
        if (preg_match('/^### (.+)$/', $line, $matches)) {
            return '<h3>' . htmlspecialchars($matches[1]) . '</h3>';
        }

        // Жирный текст
        $line = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $line);
        
        // Курсив
        $line = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $line);
        $line = preg_replace('/_(.+?)_/', '<em>$1</em>', $line);

        // Горизонтальная линия
        if (preg_match('/^---+$/', $line)) {
            return '<hr>';
        }

        // Пустая строка
        if (trim($line) === '') {
            return '<br>';
        }

        // Обычный параграф
        return '<p>' . $line . '</p>';
    }
}
