<?php

use Aerni\AdvancedSeo\Fieldtypes\SocialImagesThemeFieldtype;

it('stays out of the forms field picker', function () {
    $fieldtype = new SocialImagesThemeFieldtype;

    expect($fieldtype->selectableInForms())->toBeFalse()
        ->and($fieldtype->selectable())->toBeFalse();
});
