<?php

namespace app\modules\story\models;

use yii\base\Model;

/**
 * Модель формы генерации сказок
 */
class StoryForm extends Model
{
    public $age;
    public $language;
    public $characters = [];

    /**
     * Доступные языки
     */
    const LANGUAGE_RUSSIAN = 'ru';
    const LANGUAGE_KAZAKH = 'kk';

    /**
     * Предустановленные персонажи
     */
    public static $availableCharacters = [
        'ru' => [
            'Колобок',
            'Лиса',
            'Волк',
            'Медведь',
            'Заяц',
            'Баба-Яга',
            'Иван-царевич',
            'Василиса Прекрасная',
        ],
        'kk' => [
            'Алдар Көсе',
            'Әйел Арстан',
            'Қожанасыр',
            'Тұлпар',
            'Бурқит',
            'Қасқыр',
            'Аю',
            'Түлкі',
        ],
    ];

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['age', 'language', 'characters'], 'required'],
            ['age', 'integer', 'min' => 1, 'max' => 18],
            ['language', 'in', 'range' => [self::LANGUAGE_RUSSIAN, self::LANGUAGE_KAZAKH]],
            ['characters', 'each', 'rule' => ['string']],
            ['characters', 'validateCharacters'],
        ];
    }

    /**
     * Проверка, что выбран хотя бы один персонаж
     */
    public function validateCharacters($attribute)
    {
        if (empty($this->$attribute)) {
            $this->addError($attribute, 'Выберите хотя бы одного персонажа.');
        }
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'age' => 'Возраст ребенка',
            'language' => 'Язык сказки',
            'characters' => 'Персонажи',
        ];
    }

    /**
     * Получить список доступных языков
     */
    public static function getLanguages()
    {
        return [
            self::LANGUAGE_RUSSIAN => 'Русский',
            self::LANGUAGE_KAZAKH => 'Казахский (Қазақша)',
        ];
    }

    /**
     * Получить персонажей для выбранного языка
     */
    public function getCharactersForLanguage()
    {
        return self::$availableCharacters[$this->language] ?? self::$availableCharacters[self::LANGUAGE_RUSSIAN];
    }

    /**
     * Получить всех доступных персонажей (все языки)
     */
    public static function getAllCharacters()
    {
        $characters = [];
        foreach (self::$availableCharacters as $lang => $chars) {
            $characters = array_merge($characters, $chars);
        }
        return $characters;
    }

    /**
     * Подготовка данных для отправки в API
     */
    public function toApiFormat()
    {
        return [
            'age' => (int)$this->age,
            'language' => $this->language,
            'characters' => array_values($this->characters),
        ];
    }
}
