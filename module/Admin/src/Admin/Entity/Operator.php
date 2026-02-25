<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Operator
 *
 * @ORM\Table(name="operator")
 * @ORM\Entity
 */
class Operator
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idOperator", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idoperator;

    /**
     * @var string
     *
     * @ORM\Column(name="nameOperator", type="string", length=255, nullable=true)
     */
    private $nameoperator;

    /**
     * @var string
     *
     * @ORM\Column(name="codeOperator", type="string", length=45, nullable=true)
     */
    private $codeoperator;



    /**
     * Get idoperator
     *
     * @return integer
     */
    public function getIdoperator()
    {
        return $this->idoperator;
    }

    /**
     * Set nameoperator
     *
     * @param string $nameoperator
     *
     * @return Operator
     */
    public function setNameoperator($nameoperator)
    {
        $this->nameoperator = $nameoperator;

        return $this;
    }

    /**
     * Get nameoperator
     *
     * @return string
     */
    public function getNameoperator()
    {
        return $this->nameoperator;
    }

    /**
     * Set codeoperator
     *
     * @param string $codeoperator
     *
     * @return Operator
     */
    public function setCodeoperator($codeoperator)
    {
        $this->codeoperator = $codeoperator;

        return $this;
    }

    /**
     * Get codeoperator
     *
     * @return string
     */
    public function getCodeoperator()
    {
        return $this->codeoperator;
    }
}
