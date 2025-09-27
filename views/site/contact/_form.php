<?php

/**
 * @var View $this
 * @var ContactForm $model
 */

use app\models\ContactForm;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;

?>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <?= Yii::$app->session->getFlash('success') ?>
    </div>
<?php endif; ?>

<div class="wo-replytitle">
    <h3><?= Yii::t('content', 'Let’s Start Talking on New Project'); ?></h3>
</div>

<?php $form = ActiveForm::begin([
        'enableClientScript' => false,
        'options' => ['class' => 'wo-themeform wo-replyform']
]); ?>

    <fieldset>
        <div class="form-group form-group-half">
            <?= $form
                ->field($model, 'name')
                ->label(false)
                ->input('text',  [
                        'placeholder' => Yii::t('content', 'Your Name'),
                        'required' => ''
                ]
            ); ?>
        </div>
        <div class="form-group form-group-half">
            <?= $form
                ->field($model, 'email')
                ->label(false)
                ->input('email',  [
                        'placeholder' => Yii::t('content', 'Your Email'),
                        'required' => ''
                    ]
                ); ?>
        </div>
        <div class="form-group">
            <div class="wo-select">
                <?= $form
                    ->field($model, 'subject')
                    ->dropDownList(array_combine(ContactForm::getSubject(), ContactForm::getSubject()))
                    ->label(false)
                ; ?>
            </div>
        </div>
        <div class="form-group">
            <?= $form
                ->field($model, 'message')
                ->label(false)
                ->textarea([
                    'placeholder' => Yii::t('content', 'Enter Description'),
                    'required' => ''
                ]); ?>
        </div>
        <div class="form-group wo-form-btn">
            <?= Html::submitButton(Yii::t('content', 'Send Now'), ['class' => 'wo-btn']) ?>
        </div>
    </fieldset>

<?php ActiveForm::end(); ?>