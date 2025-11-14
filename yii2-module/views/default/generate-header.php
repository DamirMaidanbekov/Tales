<?php

use yii\helpers\Html;
use app\modules\story\models\StoryForm;

$languageNames = [
    'ru' => 'Русский',
    'kk' => 'Казахский',
];

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Генерация сказки</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .story-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h1 {
            color: #667eea;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        .story-meta {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        .story-meta strong {
            color: #333;
        }
        .story-content {
            line-height: 1.8;
            color: #333;
            font-size: 1.1em;
        }
        .story-content h1 {
            color: #667eea;
            font-size: 2em;
            margin-top: 30px;
        }
        .story-content h2 {
            color: #764ba2;
            font-size: 1.5em;
            margin-top: 25px;
        }
        .story-content h3 {
            color: #667eea;
            font-size: 1.2em;
            margin-top: 20px;
        }
        .story-content p {
            margin: 15px 0;
            text-align: justify;
        }
        .story-content strong {
            color: #667eea;
        }
        .story-content em {
            color: #764ba2;
        }
        .story-content hr {
            margin: 30px 0;
            border: none;
            border-top: 2px solid #eee;
        }
        .loading {
            text-align: center;
            color: #667eea;
            font-size: 1.2em;
            margin: 20px 0;
        }
        .loading::after {
            content: '...';
            animation: dots 1.5s steps(4, end) infinite;
        }
        @keyframes dots {
            0%, 20% { content: '.'; }
            40% { content: '..'; }
            60%, 100% { content: '...'; }
        }
        .back-button {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s;
            font-weight: bold;
        }
        .back-button:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .button-container {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
    </style>
</head>
<body>
    <div class="story-container">
        <h1>✨ Ваша сказка создаётся...</h1>
        
        <div class="story-meta">
            <p>
                <strong>Возраст:</strong> <?= Html::encode($age) ?> лет<br>
                <strong>Язык:</strong> <?= Html::encode($languageNames[$language] ?? $language) ?><br>
                <strong>Персонажи:</strong> <?= Html::encode(implode(', ', $characters)) ?>
            </p>
        </div>

        <div class="loading">Генерируем сказку специально для вас</div>
        
        <div class="story-content" id="story-content">
