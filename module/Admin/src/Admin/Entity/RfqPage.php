<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqPage
 *
 * @ORM\Table(name="rfq_page")
 * @ORM\Entity
 */
class RfqPage
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idpage", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idpage;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbFeuillets", type="integer", nullable=true)
     */
    private $nbfeuillets;

    /**
     * @var string
     *
     * @ORM\Column(name="labelPage", type="string", length=255, nullable=true)
     */
    private $labelpage;

    /**
     * @var string
     *
     * @ORM\Column(name="descPage", type="string", length=255, nullable=true)
     */
    private $descpage;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbSection", type="integer", nullable=true)
     */
    private $nbsection;



    /**
     * Get idpage
     *
     * @return integer
     */
    public function getIdpage()
    {
        return $this->idpage;
    }

    /**
     * Set nbfeuillets
     *
     * @param integer $nbfeuillets
     *
     * @return RfqPage
     */
    public function setNbfeuillets($nbfeuillets)
    {
        $this->nbfeuillets = $nbfeuillets;

        return $this;
    }

    /**
     * Get nbfeuillets
     *
     * @return integer
     */
    public function getNbfeuillets()
    {
        return $this->nbfeuillets;
    }

    /**
     * Set labelpage
     *
     * @param string $labelpage
     *
     * @return RfqPage
     */
    public function setLabelpage($labelpage)
    {
        $this->labelpage = $labelpage;

        return $this;
    }

    /**
     * Get labelpage
     *
     * @return string
     */
    public function getLabelpage()
    {
        return $this->labelpage;
    }

    /**
     * Set descpage
     *
     * @param string $descpage
     *
     * @return RfqPage
     */
    public function setDescpage($descpage)
    {
        $this->descpage = $descpage;

        return $this;
    }

    /**
     * Get descpage
     *
     * @return string
     */
    public function getDescpage()
    {
        return $this->descpage;
    }

    /**
     * Set nbsection
     *
     * @param integer $nbsection
     *
     * @return RfqPage
     */
    public function setNbsection($nbsection)
    {
        $this->nbsection = $nbsection;

        return $this;
    }

    /**
     * Get nbsection
     *
     * @return integer
     */
    public function getNbsection()
    {
        return $this->nbsection;
    }
}
