<?php

namespace Kondrashov\CrmLog\Internal\Integration\Crm;

use Bitrix\Intranet\CurrentUser;
use Kondrashov\CrmLog\Command\Log\AddLogCommand;

class CompanyEventsHandler
{
	public static function OnAfterCrmCompanyUpdate(array $fields): void
	{
		(new AddLogCommand())->execute([
			'UF_USER_ID' => (int)CurrentUser::get()->getId(),
			'UF_ENTITY_ID' => 'CRM_COMPANY',
			'UF_ELEMENT_ID' => (int)$fields['ID'],
			'UF_CHANGE_LOG' => $fields,
		]);
	}
}