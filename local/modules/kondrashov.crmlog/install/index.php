<?php

use Kondrashov\CrmLog\Internal\Integration\Crm\CompanyEventsHandler;
use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;
use Kondrashov\CrmLog\Internal\Integration\Crm\DealEventsHandler;
use Kondrashov\CrmLog\Internal\Integration\Crm\LeadEventsHandler;

class kondrashov_crmlog extends CModule
{
	public $MODULE_ID = 'kondrashov.crmlog';
	public $MODULE_NAME;

	public $MODULE_VERSION;
	public $MODULE_VERSION_DATE;

	public function __construct()
	{
		$arModuleVersion = [];

		include(__DIR__ . '/version.php');

		if (
			is_array($arModuleVersion)
			&& array_key_exists('VERSION', $arModuleVersion)
		)
		{
			$this->MODULE_VERSION = $arModuleVersion['VERSION'];
			$this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
		}

		$this->MODULE_NAME = 'Система логирования CRM';
	}

	public function doInstall(): void
	{
		$this->throwExceptionIfCantInstall();

		$this->InstallFiles();
		$this->InstallDB();
	}

	private function throwExceptionIfCantInstall(): void
	{
		if (!Loader::includeModule('highloadblock'))
		{
			throw new Exception('Необходимо установить модуль highloadblock');
		}
	}

	public function InstallDB(): bool
	{
		ModuleManager::registerModule($this->MODULE_ID);

		$this->InstallAgents();
		$this->InstallEvents();
		$this->InstallFiles();

		return true;
	}

	public function InstallAgents(): void
	{
		\CAgent::AddAgent(
			name: '\\Kondrashov\\CrmLog\\Internal\\Install\\Agent\\LogHighloadBlockInstallerAgent::execute();',
			module: $this->MODULE_ID,
			interval: null,
			next_exec: ConvertTimeStamp(time() + \CTimeZone::GetOffset() + 5, 'FULL'),
		);

		\CAgent::AddAgent(
			name: '\\Kondrashov\\CrmLog\\Internal\\Agent\\OldLogsCleanerAgent::execute();',
			module: $this->MODULE_ID,
			interval: 1800,
			next_exec: ConvertTimeStamp(time() + \CTimeZone::GetOffset() + 10, 'FULL'),
		);
	}

	public function InstallEvents(): void
	{
		foreach ($this->getEvents() as $event)
		{
			EventManager::getInstance()->registerEventHandler(
				$event['FROM_MODULE_ID'],
				$event['TYPE'],
				$event['TO_MODULE_ID'],
				$event['TO_CLASS'],
				$event['TO_METHOD'],
			);
		}
	}

	public function InstallFiles(): void
	{
		CopyDirFiles($_SERVER['DOCUMENT_ROOT'].'/local/modules/kondrashov.crmlog/install/components', $_SERVER['DOCUMENT_ROOT'].'/local/components/kondrashov', true, true);
		CopyDirFiles($_SERVER['DOCUMENT_ROOT'].'/local/modules/kondrashov.crmlog/install/index', $_SERVER['DOCUMENT_ROOT'], true, true);
	}

	public function doUninstall(): void
	{
		$this->UnInstallEvents();
		$this->UnInstallAgents();
		$this->UninstallFiles();

		ModuleManager::unRegisterModule($this->MODULE_ID);
	}

	public function UnInstallEvents(): void
	{
		foreach ($this->getEvents() as $event)
		{
			EventManager::getInstance()->unRegisterEventHandler(
				$event['FROM_MODULE_ID'],
				$event['TYPE'],
				$event['TO_MODULE_ID'],
				$event['TO_CLASS'],
				$event['TO_METHOD'],
			);
		}
	}

	public function UnInstallAgents(): void
	{
		CAgent::RemoveAgent(
			name: '\\Kondrashov\\CrmLog\\Internal\\Agent\\OldLogsCleanerAgent::execute();',
			module: $this->MODULE_ID,
		);
	}

	private function getEvents(): array
	{
		return [
			[
				'FROM_MODULE_ID' => 'crm',
				'TYPE' => 'OnAfterCrmCompanyUpdate',
				'TO_MODULE_ID' => $this->MODULE_ID,
				'TO_CLASS' => CompanyEventsHandler::class,
				'TO_METHOD' => 'OnAfterCrmCompanyUpdate',
			],
			[
				'FROM_MODULE_ID' => 'crm',
				'TYPE' => 'OnAfterCrmLeadUpdate',
				'TO_MODULE_ID' => $this->MODULE_ID,
				'TO_CLASS' => LeadEventsHandler::class,
				'TO_METHOD' => 'OnAfterCrmLeadUpdate',
			],
			[
				'FROM_MODULE_ID' => 'crm',
				'TYPE' => 'OnAfterCrmDealUpdate',
				'TO_MODULE_ID' => $this->MODULE_ID,
				'TO_CLASS' => DealEventsHandler::class,
				'TO_METHOD' => 'OnAfterCrmDealUpdate',
			],
		];
	}
}
