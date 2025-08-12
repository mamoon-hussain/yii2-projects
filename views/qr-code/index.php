<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Short URL & QR Code Generator';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin([
    'id' => 'url-form',
    'action' => Url::to(['qr-code/create-short-url']), // تأكد أن الأكشن صحيح
    'options' => ['method' => 'post'],
]); ?>

<div class="row" style="margin-top: 20%">
    <div class="col-md-6">
        <?= $form->field($model, 'original_url')->textInput(['placeholder' => 'Enter URL here...']) ?>
    </div>
    <div class="col-md-6">
        <?= Html::submitButton('OK', [
            'class' => 'btn btn-lg btn-primary',
            'style' => 'margin-top: 20px',
        ]) ?>
    </div>
</div>

<?php ActiveForm::end(); ?>

<div id="result" style="margin-top: 20px;"></div>


<?php

$baseUrl = Yii::$app->params['baseUrl'];

$script = <<< JS
var baseUrl = '{$baseUrl}';


$('#url-form').on('beforeSubmit', function(e) {
    e.preventDefault();
    var form = $(this);
    $.ajax({
        url: form.attr('action'),
        type: 'post',
        data: form.serialize(),
        success: function(data) {
            if (data.error) {
                $('#result').html('<p style="color:red;">' + data.error + '</p>');
            } else {
                if (!baseUrl.endsWith('/')) {
                baseUrl += '/';
            }
            var qrCodeFullUrl = baseUrl + data.qrCodeUrl.replace(/^\/+/, '');

                $('#result').html(
                    '<p>Short URL: <a href="' + data.shortUrl + '" target="_blank">' + data.shortUrl + '</a></p>' +
                    '<p>QR Code:</p>' +
                    '<img src="' + qrCodeFullUrl + '" alt="QR Code" />'
                );
            }
        },
        error: function() {
            $('#result').html('<p style="color:red;">حدث خطأ أثناء إرسال الطلب.</p>');
        }
    });
    return false;
});
JS;

$this->registerJs($script);
?>
