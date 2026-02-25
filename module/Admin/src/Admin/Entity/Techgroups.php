<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Techgroups
 *
 * @ORM\Table(name="techgroups")
 * @ORM\Entity
 */
class Techgroups
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idTechgroups", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idtechgroups;

    /**
     * @var string
     *
     * @ORM\Column(name="seq", type="string", length=45, nullable=true)
     */
    private $seq;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=45, nullable=true)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string", length=45, nullable=true)
     */
    private $description;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=45, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="xml_techdatas", type="text", length=65535, nullable=true)
     */
    private $xmlTechdatas;



    /**
     * Get idtechgroups
     *
     * @return integer
     */
    public function getIdtechgroups()
    {
        return $this->idtechgroups;
    }

    /**
     * Set seq
     *
     * @param string $seq
     *
     * @return Techgroups
     */
    public function setSeq($seq)
    {
        $this->seq = $seq;

        return $this;
    }

    /**
     * Get seq
     *
     * @return string
     */
    public function getSeq()
    {
        return $this->seq;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return Techgroups
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set description
     *
     * @param string $description
     *
     * @return Techgroups
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return Techgroups
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set xmlTechdatas
     *
     * @param string $xmlTechdatas
     *
     * @return Techgroups
     */
    public function setXmlTechdatas($xmlTechdatas)
    {
        $this->xmlTechdatas = $xmlTechdatas;

        return $this;
    }

    /**
     * Get xmlTechdatas
     *
     * @return string
     */
    public function getXmlTechdatas()
    {
        return $this->xmlTechdatas;
    }
}
