<?php

namespace Kondrashov\CrmLog\Command\Log;

use Bitrix\Main\Error;
use Bitrix\Main\Result;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\Web\Json;
use Kondrashov\CrmLog\Command\CommandInterface;
use Kondrashov\CrmLog\Internal\Container;
use Kondrashov\Crmlog\Internal\Repository\LogRepositoryInterface;

class AddLogCommand implements CommandInterface
{
	private LogRepositoryInterface $repository;

	public function __construct()
	{
		$this->repository = Container::getInstance()->getLogRepository();
	}

	public function execute(array $parameters): Result
	{
		$result = new Result();

		$mandatoryFields = [
			'UF_USER_ID',
			'UF_ENTITY_ID',
			'UF_ELEMENT_ID',
			'UF_CHANGE_LOG',
		];
		foreach ($mandatoryFields as $mandatoryField)
		{
			if (!isset($parameters[$mandatoryField]))
			{
				$result->addError(new Error("The field \"$mandatoryField\" is mandatory."));
			}
		}

		if (!$result->isSuccess())
		{
			return $result;
		}

		$preparedParameters = [
			'UF_USER_ID' => $parameters['UF_USER_ID'],
			'UF_ENTITY_ID' => $parameters['UF_ENTITY_ID'],
			'UF_ELEMENT_ID' => $parameters['UF_ELEMENT_ID'],
			'UF_CHANGE_LOG' => Json::encode($parameters['UF_CHANGE_LOG']),
		];

		if (
			!isset($parameters['UF_DATE'])
			|| !($parameters['UF_DATE'] instanceof DateTime)
		)
		{
			$preparedParameters['UF_DATE'] = new DateTime();
		}

		$isAdded = $this->repository->add($preparedParameters);
		if (!$isAdded)
		{
			$result->addError(new Error("Couldn't add logs"));
		}

		return $result;
	}
}