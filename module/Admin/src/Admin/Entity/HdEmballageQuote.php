<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdEmballageQuote
 *
 * @ORM\Table(name="hd_emballage_quote")
 * @ORM\Entity
 */
class HdEmballageQuote
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var boolean
     *
     * @ORM\Column(name="typeEmballage", type="boolean", nullable=false)
     */
    private $typeemballage = '1';

    /**
     * @var integer
     *
     * @ORM\Column(name="idGroupeEmballage", type="bigint", nullable=false)
     */
    private $idgroupeemballage;

    /**
     * @var integer
     *
     * @ORM\Column(name="qteEmballageImpose", type="integer", nullable=true)
     */
    private $qteemballageimpose;

    /**
     * @var integer
     *
     * @ORM\Column(name="idQuote", type="bigint", nullable=false)
     */
    private $idquote;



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
     * Set typeemballage
     *
     * @param boolean $typeemballage
     *
     * @return HdEmballageQuote
     */
    public function setTypeemballage($typeemballage)
    {
        $this->typeemballage = $typeemballage;

        return $this;
    }

    /**
     * Get typeemballage
     *
     * @return boolean
     */
    public function getTypeemballage()
    {
        return $this->typeemballage;
    }

    /**
     * Set idgroupeemballage
     *
     * @param integer $idgroupeemballage
     *
     * @return HdEmballageQuote
     */
    public function setIdgroupeemballage($idgroupeemballage)
    {
        $this->idgroupeemballage = $idgroupeemballage;

        return $this;
    }

    /**
     * Get idgroupeemballage
     *
     * @return integer
     */
    public function getIdgroupeemballage()
    {
        return $this->idgroupeemballage;
    }

    /**
     * Set qteemballageimpose
     *
     * @param integer $qteemballageimpose
     *
     * @return HdEmballageQuote
     */
    public function setQteemballageimpose($qteemballageimpose)
    {
        $this->qteemballageimpose = $qteemballageimpose;

        return $this;
    }

    /**
     * Get qteemballageimpose
     *
     * @return integer
     */
    public function getQteemballageimpose()
    {
        return $this->qteemballageimpose;
    }

    /**
     * Set idquote
     *
     * @param integer $idquote
     *
     * @return HdEmballageQuote
     */
    public function setIdquote($idquote)
    {
        $this->idquote = $idquote;

        return $this;
    }

    /**
     * Get idquote
     *
     * @return integer
     */
    public function getIdquote()
    {
        return $this->idquote;
    }
}
