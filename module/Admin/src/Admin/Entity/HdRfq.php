<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdRfq
 *
 * @ORM\Table(name="hd_rfq", indexes={@ORM\Index(name="fk_hd_rfq_hd_quote1_idx", columns={"ifkquote"}), @ORM\Index(name="idfksupplier", columns={"idfksupplier"}), @ORM\Index(name="idfkOffrePrix", columns={"idfkOffrePrix"})})
 * @ORM\Entity
 */
class HdRfq
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_rfq", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idRfq;

    /**
     * @var integer
     *
     * @ORM\Column(name="old_id", type="bigint", nullable=true)
     */
    private $oldId;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateCreationRfq", type="datetime", nullable=true)
     */
    private $datecreationrfq;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateUpdateRfq", type="datetime", nullable=true)
     */
    private $dateupdaterfq;

    /**
     * @var string
     *
     * @ORM\Column(name="etatDemande", type="string", length=45, nullable=true)
     */
    private $etatdemande;

    /**
     * @var \Admin\Entity\HdOffrePrix
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdOffrePrix")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfkOffrePrix", referencedColumnName="id")
     * })
     */
    private $idfkoffreprix;

    /**
     * @var \Admin\Entity\HdQuote
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdQuote")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="ifkquote", referencedColumnName="id")
     * })
     */
    private $ifkquote;

    /**
     * @var \Admin\Entity\HdSupplier
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdSupplier")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfksupplier", referencedColumnName="id")
     * })
     */
    private $idfksupplier;



    /**
     * Get idRfq
     *
     * @return integer
     */
    public function getIdRfq()
    {
        return $this->idRfq;
    }

    /**
     * Set oldId
     *
     * @param integer $oldId
     *
     * @return HdRfq
     */
    public function setOldId($oldId)
    {
        $this->oldId = $oldId;

        return $this;
    }

    /**
     * Get oldId
     *
     * @return integer
     */
    public function getOldId()
    {
        return $this->oldId;
    }

    /**
     * Set datecreationrfq
     *
     * @param \DateTime $datecreationrfq
     *
     * @return HdRfq
     */
    public function setDatecreationrfq($datecreationrfq)
    {
        $this->datecreationrfq = $datecreationrfq;

        return $this;
    }

    /**
     * Get datecreationrfq
     *
     * @return \DateTime
     */
    public function getDatecreationrfq()
    {
        return $this->datecreationrfq;
    }

    /**
     * Set dateupdaterfq
     *
     * @param \DateTime $dateupdaterfq
     *
     * @return HdRfq
     */
    public function setDateupdaterfq($dateupdaterfq)
    {
        $this->dateupdaterfq = $dateupdaterfq;

        return $this;
    }

    /**
     * Get dateupdaterfq
     *
     * @return \DateTime
     */
    public function getDateupdaterfq()
    {
        return $this->dateupdaterfq;
    }

    /**
     * Set etatdemande
     *
     * @param string $etatdemande
     *
     * @return HdRfq
     */
    public function setEtatdemande($etatdemande)
    {
        $this->etatdemande = $etatdemande;

        return $this;
    }

    /**
     * Get etatdemande
     *
     * @return string
     */
    public function getEtatdemande()
    {
        return $this->etatdemande;
    }

    /**
     * Set idfkoffreprix
     *
     * @param \Admin\Entity\HdOffrePrix $idfkoffreprix
     *
     * @return HdRfq
     */
    public function setIdfkoffreprix(\Admin\Entity\HdOffrePrix $idfkoffreprix = null)
    {
        $this->idfkoffreprix = $idfkoffreprix;

        return $this;
    }

    /**
     * Get idfkoffreprix
     *
     * @return \Admin\Entity\HdOffrePrix
     */
    public function getIdfkoffreprix()
    {
        return $this->idfkoffreprix;
    }

    /**
     * Set ifkquote
     *
     * @param \Admin\Entity\HdQuote $ifkquote
     *
     * @return HdRfq
     */
    public function setIfkquote(\Admin\Entity\HdQuote $ifkquote = null)
    {
        $this->ifkquote = $ifkquote;

        return $this;
    }

    /**
     * Get ifkquote
     *
     * @return \Admin\Entity\HdQuote
     */
    public function getIfkquote()
    {
        return $this->ifkquote;
    }

    /**
     * Set idfksupplier
     *
     * @param \Admin\Entity\HdSupplier $idfksupplier
     *
     * @return HdRfq
     */
    public function setIdfksupplier(\Admin\Entity\HdSupplier $idfksupplier = null)
    {
        $this->idfksupplier = $idfksupplier;

        return $this;
    }

    /**
     * Get idfksupplier
     *
     * @return \Admin\Entity\HdSupplier
     */
    public function getIdfksupplier()
    {
        return $this->idfksupplier;
    }
}
