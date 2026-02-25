<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Processemail
 *
 * @ORM\Table(name="processemail")
 * @ORM\Entity
 */
class Processemail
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
     * @ORM\Column(name="idProcessEmail", type="integer", nullable=false)
     */
    private $idprocessemail;

    /**
     * @var boolean
     *
     * @ORM\Column(name="statusProcessEmail", type="boolean", nullable=false)
     */
    private $statusprocessemail;

    /**
     * @var string
     *
     * @ORM\Column(name="templateProcessEmail", type="string", length=255, nullable=false)
     */
    private $templateprocessemail;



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
     * Set idprocessemail
     *
     * @param integer $idprocessemail
     *
     * @return Processemail
     */
    public function setIdprocessemail($idprocessemail)
    {
        $this->idprocessemail = $idprocessemail;

        return $this;
    }

    /**
     * Get idprocessemail
     *
     * @return integer
     */
    public function getIdprocessemail()
    {
        return $this->idprocessemail;
    }

    /**
     * Set statusprocessemail
     *
     * @param boolean $statusprocessemail
     *
     * @return Processemail
     */
    public function setStatusprocessemail($statusprocessemail)
    {
        $this->statusprocessemail = $statusprocessemail;

        return $this;
    }

    /**
     * Get statusprocessemail
     *
     * @return boolean
     */
    public function getStatusprocessemail()
    {
        return $this->statusprocessemail;
    }

    /**
     * Set templateprocessemail
     *
     * @param string $templateprocessemail
     *
     * @return Processemail
     */
    public function setTemplateprocessemail($templateprocessemail)
    {
        $this->templateprocessemail = $templateprocessemail;

        return $this;
    }

    /**
     * Get templateprocessemail
     *
     * @return string
     */
    public function getTemplateprocessemail()
    {
        return $this->templateprocessemail;
    }
}
