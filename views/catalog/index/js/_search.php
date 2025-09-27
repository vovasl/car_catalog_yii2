<?php

/**
 * @var View $this
 */

use yii\helpers\Url;
use yii\web\View;

$modelUrl = Url::to(['catalog/car-model']);
$yearUrl = Url::to(['catalog/year']);

$js = <<<JS

    var formSelector = '.car-search-form';
    var form = $(formSelector);
    var submit = $(formSelector + ' .car-search');
    var vin = $(formSelector + ' input[name="searchvin"]');
    var brand = $(formSelector + ' select[name="brand"]');
    var model = $(formSelector + ' select[name="carModel"]');
    var year = $(formSelector + ' select[name="year"]');
    var csrfToken = $('meta[name="csrf-token"]').attr("content");

    // change vin field
    vin.on('keyup', function () {
        if($(this).val() == '') {
            brand.prop("disabled", false);
            if(brand.val() !=  '') model.prop("disabled", false);
            if(model.val() != '') year.prop("disabled", false);
        }
        else {
            brand.prop("disabled", true);
            model.prop("disabled", true);
            year.prop("disabled", true);
        }
    });
    
    // change brand field
    brand.on('change', function () {
        year.find('option:not(:first)').remove();
        var data = {brand: $(this).val(), _csrf : csrfToken};
        $.ajax({
            url: '{$modelUrl}',
            type: 'POST',
            data: data,
            success: function(items) {
                model.find('option:not(:first)').remove();
                model.prop("disabled", false);
                $.each(items, function(index, item) {
                    model.append(new Option(item.text, item.val));
                });
                
                year.prop("disabled", true);
            },
            error: function() {
                console.log('Error - change brand');
            }
        });
    });
    
    // change model field
    model.on('change', function () {
        var data = {brand: brand.val(), carModel: $(this).val(), _csrf : csrfToken};
        $.ajax({
            url: '{$yearUrl}',
            type: 'POST',
            data: data,
            success: function(items) {
                year.find('option:not(:first)').remove();
                year.prop("disabled", false);
                $.each(items, function(index, item) {
                    year.append(new Option(item.text, item.val));
                });
            },
            error: function() {
                console.log('Error - change carModel');
            }
        });
    });

    // submit form
    submit.on('click', function () {

        // submit vin search
        if(vin.val() != '') {
            var url = form.data('action-vin') + "?searchvin=" + vin.val();
            window.location = url;
            return false;
        }

        // submit catalog search
        vin.prop("disabled", true)
        if(brand.val() == '') brand.prop("disabled", true);
        if(model.val() == '') model.prop("disabled", true);
        if(year.val() == '') year.prop("disabled", true);
        form.submit();
        return false;
    });

JS;

$this->registerJs($js, View::POS_READY);

?>
