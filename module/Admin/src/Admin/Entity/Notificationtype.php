<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Notificationtype
 *
 * @ORM\Table(name="notificationtype")
 * @ORM\Entity
 */
class Notificationtype
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idType", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idtype;

    /**
     * @var string
     *
     * @ORM\Column(name="nameType", type="string", length=255, nullable=false)
     */
    private $nametype;

    /**
     * @var string
     *
     * @ORM\Column(name="codeType", type="string", length=255, nullable=false)
     */
    private $codetype;



    /**
     * Get idtype
     *
     * @return integer
     */
    public function getIdtype()
    {
        return $this->idtype;
    }

    /**
     * Set nametype
     *
     * @param string $nametype
     *
     * @return Notificationtype
     */
    public function setNametype($nametype)
    {
        $this->nametype = $nametype;

        return $this;
    }

    /**
     * Get nametype
     *
     * @return string
     */
    public function getNametype()
    {
        return $this->nametype;
    }

    /**
     * Set codetype
     *
     * @param string $codetype
     *
     * @return Notificationtype
     */
    public function setCodetype($codetype)
    {
        $this->codetype = $codetype;

        return $this;
    }

    /**
     * Get codetype
     *
     * @return string
     */
    public function getCodetype()
    {
        return $this->codetype;
    }
}
