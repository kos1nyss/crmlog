<?php

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->SetTitle('Логи');

/** @var $APPLICATION \CMain */
$APPLICATION->IncludeComponent(
	'kondrashov:crmlog.grid',
	'',
	[],
);

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
