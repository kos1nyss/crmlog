<?php

namespace Kondrashov\CrmLog\Command;

use Bitrix\Main\Result;

interface CommandInterface
{
	public function execute(array $parameters): Result;
}