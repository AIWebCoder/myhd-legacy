<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqPackingtype
 *
 * @ORM\Table(name="rfq_packingtype")
 * @ORM\Entity
 */
class RfqPackingtype
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idPackingType", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idpackingtype;

    /**
     * @var integer
     *
     * @ORM\Column(name="seqPacking", type="bigint", nullable=true)
     */
    private $seqpacking;

    /**
     * @var string
     *
     * @ORM\Column(name="typePacking", type="string", length=255, nullable=true)
     */
    private $typepacking;

    /**
     * @var string
     *
     * @ORM\Column(name="labelPacking", type="string", length=255, nullable=false)
     */
    private $labelpacking;

    /**
     * @var integer
     *
     * @ORM\Column(name="subSeqPacking", type="bigint", nullable=true)
     */
    private $subseqpacking;

    /**
     * @var string
     *
     * @ORM\Column(name="subTypePacking", type="string", length=255, nullable=true)
     */
    private $subtypepacking;



    /**
     * Get idpackingtype
     *
     * @return integer
     */
    public function getIdpackingtype()
    {
        return $this->idpackingtype;
    }

    /**
     * Set seqpacking
     *
     * @param integer $seqpacking
     *
     * @return RfqPackingtype
     */
    public function setSeqpacking($seqpacking)
    {
        $this->seqpacking = $seqpacking;

        return $this;
    }

    /**
     * Get seqpacking
     *
     * @return integer
     */
    public function getSeqpacking()
    {
        return $this->seqpacking;
    }

    /**
     * Set typepacking
     *
     * @param string $typepacking
     *
     * @return RfqPackingtype
     */
    public function setTypepacking($typepacking)
    {
        $this->typepacking = $typepacking;

        return $this;
    }

    /**
     * Get typepacking
     *
     * @return string
     */
    public function getTypepacking()
    {
        return $this->typepacking;
    }

    /**
     * Set labelpacking
     *
     * @param string $labelpacking
     *
     * @return RfqPackingtype
     */
    public function setLabelpacking($labelpacking)
    {
        $this->labelpacking = $labelpacking;

        return $this;
    }

    /**
     * Get labelpacking
     *
     * @return string
     */
    public function getLabelpacking()
    {
        return $this->labelpacking;
    }

    /**
     * Set subseqpacking
     *
     * @param integer $subseqpacking
     *
     * @return RfqPackingtype
     */
    public function setSubseqpacking($subseqpacking)
    {
        $this->subseqpacking = $subseqpacking;

        return $this;
    }

    /**
     * Get subseqpacking
     *
     * @return integer
     */
    public function getSubseqpacking()
    {
        return $this->subseqpacking;
    }

    /**
     * Set subtypepacking
     *
     * @param string $subtypepacking
     *
     * @return RfqPackingtype
     */
    public function setSubtypepacking($subtypepacking)
    {
        $this->subtypepacking = $subtypepacking;

        return $this;
    }

    /**
     * Get subtypepacking
     *
     * @return string
     */
    public function getSubtypepacking()
    {
        return $this->subtypepacking;
    }
}
