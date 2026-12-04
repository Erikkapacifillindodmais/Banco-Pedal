<?php

abstract class Pedal{

    protected string $nome;
    protected string $marca;
    protected string $subTipo;
    protected int $anoProducao;
    protected float $voltagem;
    protected float $corrente; //Em Miliamperes Ma
    protected bool $centroPositivo;
    protected bool $stereo;
    protected bool $truebypass;

    public function __construct(string $nome, string $marca, string $subTipo, int $anoProducao, float $voltagem, float $corrente, bool $centroPositivo,bool $stereo, bool $truebypass ) {
        $this->nome = $nome;
        $this->marca = $marca;
        $this->subTipo = $subTipo;
        $this->anoProducao = $anoProducao;
        $this->voltagem = $voltagem;
        $this->corrente = $corrente;
        $this->centroPositivo = $centroPositivo;
        $this->stereo = $stereo;
        $this->truebypass = $truebypass;
    }

    abstract public function getTipo();

    /**
     * Get the value of nome
     */
    public function getNome(): string
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of marca
     */
    public function getMarca(): string
    {
        return $this->marca;
    }

    /**
     * Set the value of marca
     */
    public function setMarca(string $marca): self
    {
        $this->marca = $marca;

        return $this;
    }

    /**
     * Get the value of subTipo
     */
    public function getSubTipo(): string
    {
        return $this->subTipo;
    }

    /**
     * Set the value of subTipo
     */
    public function setSubTipo(string $subTipo): self
    {
        $this->subTipo = $subTipo;

        return $this;
    }

    /**
     * Get the value of anoProducao
     */
    public function getAnoProducao(): int
    {
        return $this->anoProducao;
    }

    /**
     * Set the value of anoProducao
     */
    public function setAnoProducao(int $anoProducao): self
    {
        $this->anoProducao = $anoProducao;

        return $this;
    }

    /**
     * Get the value of voltagem
     */
    public function getVoltagem(): float
    {
        return $this->voltagem;
    }

    /**
     * Set the value of voltagem
     */
    public function setVoltagem(float $voltagem): self
    {
        $this->voltagem = $voltagem;

        return $this;
    }

    /**
     * Get the value of corrente
     */
    public function getCorrente(): float
    {
        return $this->corrente;
    }

    /**
     * Set the value of corrente
     */
    public function setCorrente(float $corrente): self
    {
        $this->corrente = $corrente;

        return $this;
    }

    /**
     * Get the value of centroPositivo
     */
    public function isCentroPositivo(): bool
    {
        return $this->centroPositivo;
    }

    /**
     * Set the value of centroPositivo
     */
    public function setCentroPositivo(bool $centroPositivo): self
    {
        $this->centroPositivo = $centroPositivo;

        return $this;
    }

    /**
     * Get the value of stereo
     */
    public function isStereo(): bool
    {
        return $this->stereo;
    }

    /**
     * Set the value of stereo
     */
    public function setStereo(bool $stereo): self
    {
        $this->stereo = $stereo;

        return $this;
    }

    /**
     * Get the value of truebypass
     */
    public function isTruebypass(): bool
    {
        return $this->truebypass;
    }

    /**
     * Set the value of truebypass
     */
    public function setTruebypass(bool $truebypass): self
    {
        $this->truebypass = $truebypass;

        return $this;
    }
}