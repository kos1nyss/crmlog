<?php

namespace Kondrashov\CrmLog\Internal\Integration\Crm;

use Bitrix\Intranet\CurrentUser;
use Kondrashov\CrmLog\Command\Log\AddLogCommand;

class LeadEventsHandler
{
	public static function OnAfterCrmLeadUpdate(array $fields): void
	{
		(new AddLogCommand())->execute([
			'UF_USER_ID' => (int)CurrentUser::get()->getId(),
			'UF_ENTITY_ID' => 'CRM_LEAD',
			'UF_ELEMENT_ID' => (int)$fields['ID'],
			'UF_CHANGE_LOG' => $fields,
		]);
	}
}