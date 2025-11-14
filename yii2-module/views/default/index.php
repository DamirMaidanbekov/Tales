<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\story\models\StoryForm;

$this->title = 'Генератор сказок';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="story-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="story-form">
        <?php $form = ActiveForm::begin([
            'id' => 'story-form',
            'options' => ['class' => 'form-horizontal'],
            'fieldConfig' => [
                'template' => "{label}\n<div class=\"col-lg-8\">{input}</div>\n<div class=\"col-lg-8 offset-lg-3\">{error}</div>",
                'labelOptions' => ['class' => 'col-lg-3 control-label'],
            ],
        ]); ?>

        <?= $form->field($model, 'age')->textInput([
            'type' => 'number',
            'min' => 1,
            'max' => 18,
            'placeholder' => 'Введите возраст ребенка (1-18 лет)',
        ])->hint('Укажите возраст ребенка от 1 до 18 лет') ?>

        <?= $form->field($model, 'language')->dropDownList(
            StoryForm::getLanguages(),
            [
                'prompt' => 'Выберите язык',
                'id' => 'language-select',
                'onchange' => 'updateCharacters(this.value)',
            ]
        ) ?>

        <div class="form-group">
            <label class="col-lg-3 control-label">Персонажи</label>
            <div class="col-lg-8">
                <div id="characters-container">
                    <?php foreach (StoryForm::$availableCharacters as $lang => $characters): ?>
                        <div class="characters-group" data-language="<?= $lang ?>" style="<?= $lang !== $model->language ? 'display: none;' : '' ?>">
                            <?php foreach ($characters as $character): ?>
                                <label class="checkbox-inline character-checkbox">
                                    <?= Html::checkbox(
                                        'StoryForm[characters][]',
                                        in_array($character, $model->characters),
                                        ['value' => $character, 'id' => 'character-' . md5($character)]
                                    ) ?>
                                    <?= Html::encode($character) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="hint-block">Выберите хотя бы одного персонажа для сказки</p>
                <?php if ($model->hasErrors('characters')): ?>
                    <p class="help-block help-block-error"><?= Html::error($model, 'characters') ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <div class="col-lg-offset-3 col-lg-8">
                <?= Html::submitButton('Создать сказку', ['class' => 'btn btn-primary btn-lg']) ?>
                <?= Html::a('Сбросить', ['index'], ['class' => 'btn btn-default']) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<style>
    .story-form {
        max-width: 800px;
        margin: 20px auto;
        padding: 30px;
        background: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .character-checkbox {
        display: inline-block;
        padding: 8px 15px;
        margin: 5px;
        background: #fff;
        border: 2px solid #ddd;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .character-checkbox:hover {
        border-color: #337ab7;
        background: #f0f8ff;
    }

    .character-checkbox input[type="checkbox"] {
        margin-right: 5px;
    }

    .character-checkbox input[type="checkbox"]:checked + span,
    .character-checkbox:has(input[type="checkbox"]:checked) {
        background: #337ab7;
        color: white;
        border-color: #337ab7;
    }

    #characters-container {
        padding: 15px;
        background: #fff;
        border-radius: 5px;
        border: 1px solid #ddd;
    }

    .hint-block {
        margin-top: 10px;
        color: #999;
        font-size: 12px;
    }

    .btn-lg {
        padding: 12px 30px;
        font-size: 16px;
    }

    h1 {
        color: #333;
        margin-bottom: 30px;
        text-align: center;
    }
</style>

<script>
function updateCharacters(language) {
    // Hide all character groups
    document.querySelectorAll('.characters-group').forEach(function(group) {
        group.style.display = 'none';
        // Uncheck all checkboxes in hidden groups
        group.querySelectorAll('input[type="checkbox"]').forEach(function(checkbox) {
            checkbox.checked = false;
        });
    });
    
    // Show the selected language group
    const selectedGroup = document.querySelector('.characters-group[data-language="' + language + '"]');
    if (selectedGroup) {
        selectedGroup.style.display = 'block';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const languageSelect = document.getElementById('language-select');
    if (languageSelect.value) {
        updateCharacters(languageSelect.value);
    }
});
</script>
