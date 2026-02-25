<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Processemaillang
 *
 * @ORM\Table(name="processemaillang")
 * @ORM\Entity
 */
class Processemaillang
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var integer
     *
     * @ORM\Column(name="langIdlang", type="integer", nullable=false)
     */
    private $langidlang;

    /**
     * @var integer
     *
     * @ORM\Column(name="processemailIdprocessemail", type="integer", nullable=false)
     */
    private $processemailidprocessemail;

    /**
     * @var string
     *
     * @ORM\Column(name="nameProcessEmail", type="string", length=100, nullable=false)
     */
    private $nameprocessemail;

    /**
     * @var string
     *
     * @ORM\Column(name="descProcessEmail", type="string", length=255, nullable=false)
     */
    private $descprocessemail;



    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set langidlang
     *
     * @param integer $langidlang
     *
     * @return Processemaillang
     */
    public function setLangidlang($langidlang)
    {
        $this->langidlang = $langidlang;

        return $this;
    }

    /**
     * Get langidlang
     *
     * @return integer
     */
    public function getLangidlang()
    {
        return $this->langidlang;
    }

    /**
     * Set processemailidprocessemail
     *
     * @param integer $processemailidprocessemail
     *
     * @return Processemaillang
     */
    public function setProcessemailidprocessemail($processemailidprocessemail)
    {
        $this->processemailidprocessemail = $processemailidprocessemail;

        return $this;
    }

    /**
     * Get processemailidprocessemail
     *
     * @return integer
     */
    public function getProcessemailidprocessemail()
    {
        return $this->processemailidprocessemail;
    }

    /**
     * Set nameprocessemail
     *
     * @param string $nameprocessemail
     *
     * @return Processemaillang
     */
    public function setNameprocessemail($nameprocessemail)
    {
        $this->nameprocessemail = $nameprocessemail;

        return $this;
    }

    /**
     * Get nameprocessemail
     *
     * @return string
     */
    public function getNameprocessemail()
    {
        return $this->nameprocessemail;
    }

    /**
     * Set descprocessemail
     *
     * @param string $descprocessemail
     *
     * @return Processemaillang
     */
    public function setDescprocessemail($descprocessemail)
    {
        $this->descprocessemail = $descprocessemail;

        return $this;
    }

    /**
     * Get descprocessemail
     *
     * @return string
     */
    public function getDescprocessemail()
    {
        return $this->descprocessemail;
    }
}
