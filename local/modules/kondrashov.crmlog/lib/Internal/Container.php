<?php

namespace Kondrashov\CrmLog\Internal;

use Kondrashov\CrmLog\Internal\Repository\HighloadBlock\LogRepository;
use Kondrashov\CrmLog\Internal\Repository\LogRepositoryInterface;

class Container
{
	private static $instance;
	private array $instances = [];

	private function __construct()
	{
	}

	private function __clone()
	{
	}

	public static function getInstance(): static
	{
		if (static::$instance)
		{
			return static::$instance;
		}

		static::$instance = new Container();

		return static::$instance;
	}

	public function getLogRepository(): LogRepositoryInterface
	{
		return $this->getClassByCode(ClassCode::LOG_REPOSITORY);
	}

	private function getClassByCode(string $code): mixed
	{
		if (array_key_exists($code, $this->instances))
		{
			return $this->instances[$code];
		}

		$r = new LogRepository();
		$className = $this->getClassMap()[$code] ?? null;
		if (!$className)
		{
			return null;
		}

		$class = new $className();
		$this->instances[$code] = $class;

		return $class;
	}

	private function getClassMap(): array
	{
		return [
			ClassCode::LOG_REPOSITORY => LogRepository::class,
		];
	}
}