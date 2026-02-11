<?php

namespace Kondrashov\CrmLog\Internal\Agent;

use Bitrix\Main\Type\Date;
use Kondrashov\CrmLog\Command\Log\DeleteLogCommand;

final class OldLogsCleanerAgent
{
	public static function execute(): string
	{
		$date = new Date();
		$date->setDate(
			(int)$date->format('Y'),
			(int)$date->format('m') - 1,
			(int)$date->format('d'),
		);

		(new DeleteLogCommand())->execute([
			'FILTER' => [
				'<=UF_DATE' => $date->format('d.m.Y') . ' 00:00:00',
			],
			'LIMIT' => 10,
		]);

		return '\\Kondrashov\\CrmLog\\Internal\\Agent\\OldLogsCleanerAgent::execute()';
	}
}