<?php

declare(strict_types=1);

class Car
{
	private string $num_telaio;

	public function __construct(string $num_telaio)
	{
		$this->num_telaio = $num_telaio;
	}

	protected function getNumTelaio(): string
	{
		return $this->num_telaio;
	}
}

class Fiat extends Car
{
	protected string $license;
	protected string $name;

	public function __construct(string $num_telaio, string $license, string $name)
	{
		parent::__construct($num_telaio);
		$this->license = $license;
		$this->name = $name;
	}

	public function stampaDettagli(): string
	{
		return "La mia macchina e' {$this->name}, con targa {$this->license} e nmero di Telaio {$this->getNumTelaio()}";
	}
}

$auto = new Fiat('1234', 'ND 123 OJ', 'Opel');
echo $auto->stampaDettagli() . PHP_EOL;
