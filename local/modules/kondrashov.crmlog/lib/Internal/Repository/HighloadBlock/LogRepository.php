<?php

namespace Kondrashov\CrmLog\Internal\Repository\HighloadBlock;

use Kondrashov\CrmLog\Internal\Entity\HighloadBlockName;
use Kondrashov\CrmLog\Internal\Repository\LogRepositoryInterface;

class LogRepository extends AbstractHighloadBlockRepository implements LogRepositoryInterface
{
	protected function getHighloadBlockName(): string
	{
		return HighloadBlockName::CRM_LOG;
	}
}