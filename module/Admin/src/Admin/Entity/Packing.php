<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Packing
 *
 * @ORM\Table(name="packing")
 * @ORM\Entity
 */
class Packing
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idPacking", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idpacking;

    /**
     * @var string
     *
     * @ORM\Column(name="packingTxt", type="text", length=65535, nullable=true)
     */
    private $packingtxt;

    /**
     * @var string
     *
     * @ORM\Column(name="packingNotes", type="text", length=65535, nullable=true)
     */
    private $packingnotes;



    /**
     * Get idpacking
     *
     * @return integer
     */
    public function getIdpacking()
    {
        return $this->idpacking;
    }

    /**
     * Set packingtxt
     *
     * @param string $packingtxt
     *
     * @return Packing
     */
    public function setPackingtxt($packingtxt)
    {
        $this->packingtxt = $packingtxt;

        return $this;
    }

    /**
     * Get packingtxt
     *
     * @return string
     */
    public function getPackingtxt()
    {
        return $this->packingtxt;
    }

    /**
     * Set packingnotes
     *
     * @param string $packingnotes
     *
     * @return Packing
     */
    public function setPackingnotes($packingnotes)
    {
        $this->packingnotes = $packingnotes;

        return $this;
    }

    /**
     * Get packingnotes
     *
     * @return string
     */
    public function getPackingnotes()
    {
        return $this->packingnotes;
    }
}
