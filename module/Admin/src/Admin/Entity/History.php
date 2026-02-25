<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * History
 *
 * @ORM\Table(name="history")
 * @ORM\Entity
 */
class History
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idHistory", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idhistory;

    /**
     * @var string
     *
     * @ORM\Column(name="nameHistory", type="string", length=250, nullable=false)
     */
    private $namehistory;

    /**
     * @var string
     *
     * @ORM\Column(name="valueHistory", type="text", length=65535, nullable=false)
     */
    private $valuehistory;

    /**
     * @var boolean
     *
     * @ORM\Column(name="sendEmailHistory", type="boolean", nullable=false)
     */
    private $sendemailhistory;



    /**
     * Get idhistory
     *
     * @return integer
     */
    public function getIdhistory()
    {
        return $this->idhistory;
    }

    /**
     * Set namehistory
     *
     * @param string $namehistory
     *
     * @return History
     */
    public function setNamehistory($namehistory)
    {
        $this->namehistory = $namehistory;

        return $this;
    }

    /**
     * Get namehistory
     *
     * @return string
     */
    public function getNamehistory()
    {
        return $this->namehistory;
    }

    /**
     * Set valuehistory
     *
     * @param string $valuehistory
     *
     * @return History
     */
    public function setValuehistory($valuehistory)
    {
        $this->valuehistory = $valuehistory;

        return $this;
    }

    /**
     * Get valuehistory
     *
     * @return string
     */
    public function getValuehistory()
    {
        return $this->valuehistory;
    }

    /**
     * Set sendemailhistory
     *
     * @param boolean $sendemailhistory
     *
     * @return History
     */
    public function setSendemailhistory($sendemailhistory)
    {
        $this->sendemailhistory = $sendemailhistory;

        return $this;
    }

    /**
     * Get sendemailhistory
     *
     * @return boolean
     */
    public function getSendemailhistory()
    {
        return $this->sendemailhistory;
    }
}
