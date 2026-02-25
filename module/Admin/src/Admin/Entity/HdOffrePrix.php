<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdOffrePrix
 *
 * @ORM\Table(name="hd_offre_prix")
 * @ORM\Entity
 */
class HdOffrePrix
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
     * @var integer
     *
     * @ORM\Column(name="old_id", type="bigint", nullable=true)
     */
    private $oldId;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isOffreElementsManquants", type="boolean", nullable=false)
     */
    private $isoffreelementsmanquants = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="qte", type="integer", nullable=true)
     */
    private $qte;

    /**
     * @var string
     *
     * @ORM\Column(name="prix", type="decimal", precision=10, scale=2, nullable=false)
     */
    private $prix;

    /**
     * @var string
     *
     * @ORM\Column(name="livraison", type="string", length=45, nullable=false)
     */
    private $livraison;

    /**
     * @var string
     *
     * @ORM\Column(name="referenceFrs", type="string", length=45, nullable=true)
     */
    private $referencefrs;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateOffrePrix", type="datetime", nullable=false)
     */
    private $dateoffreprix;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateUpdateOffrePrix", type="datetime", nullable=true)
     */
    private $dateupdateoffreprix;

    /**
     * @var string
     *
     * @ORM\Column(name="etatOffrePrix", type="string", length=255, nullable=true)
     */
    private $etatoffreprix;

    /**
     * @var string
     *
     * @ORM\Column(name="txtCodeRefus", type="string", length=255, nullable=true)
     */
    private $txtcoderefus;

    /**
     * @var string
     *
     * @ORM\Column(name="comment", type="text", length=65535, nullable=true)
     */
    private $comment;

    /**
     * @var string
     *
     * @ORM\Column(name="remarqueForcage", type="text", length=65535, nullable=true)
     */
    private $remarqueforcage;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkRfq", type="bigint", nullable=false)
     */
    private $idfkrfq;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkSupplier", type="bigint", nullable=false)
     */
    private $idfksupplier;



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
     * Set oldId
     *
     * @param integer $oldId
     *
     * @return HdOffrePrix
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
     * Set isoffreelementsmanquants
     *
     * @param boolean $isoffreelementsmanquants
     *
     * @return HdOffrePrix
     */
    public function setIsoffreelementsmanquants($isoffreelementsmanquants)
    {
        $this->isoffreelementsmanquants = $isoffreelementsmanquants;

        return $this;
    }

    /**
     * Get isoffreelementsmanquants
     *
     * @return boolean
     */
    public function getIsoffreelementsmanquants()
    {
        return $this->isoffreelementsmanquants;
    }

    /**
     * Set qte
     *
     * @param integer $qte
     *
     * @return HdOffrePrix
     */
    public function setQte($qte)
    {
        $this->qte = $qte;

        return $this;
    }

    /**
     * Get qte
     *
     * @return integer
     */
    public function getQte()
    {
        return $this->qte;
    }

    /**
     * Set prix
     *
     * @param string $prix
     *
     * @return HdOffrePrix
     */
    public function setPrix($prix)
    {
        $this->prix = $prix;

        return $this;
    }

    /**
     * Get prix
     *
     * @return string
     */
    public function getPrix()
    {
        return $this->prix;
    }

    /**
     * Set livraison
     *
     * @param string $livraison
     *
     * @return HdOffrePrix
     */
    public function setLivraison($livraison)
    {
        $this->livraison = $livraison;

        return $this;
    }

    /**
     * Get livraison
     *
     * @return string
     */
    public function getLivraison()
    {
        return $this->livraison;
    }

    /**
     * Set referencefrs
     *
     * @param string $referencefrs
     *
     * @return HdOffrePrix
     */
    public function setReferencefrs($referencefrs)
    {
        $this->referencefrs = $referencefrs;

        return $this;
    }

    /**
     * Get referencefrs
     *
     * @return string
     */
    public function getReferencefrs()
    {
        return $this->referencefrs;
    }

    /**
     * Set dateoffreprix
     *
     * @param \DateTime $dateoffreprix
     *
     * @return HdOffrePrix
     */
    public function setDateoffreprix($dateoffreprix)
    {
        $this->dateoffreprix = $dateoffreprix;

        return $this;
    }

    /**
     * Get dateoffreprix
     *
     * @return \DateTime
     */
    public function getDateoffreprix()
    {
        return $this->dateoffreprix;
    }

    /**
     * Set dateupdateoffreprix
     *
     * @param \DateTime $dateupdateoffreprix
     *
     * @return HdOffrePrix
     */
    public function setDateupdateoffreprix($dateupdateoffreprix)
    {
        $this->dateupdateoffreprix = $dateupdateoffreprix;

        return $this;
    }

    /**
     * Get dateupdateoffreprix
     *
     * @return \DateTime
     */
    public function getDateupdateoffreprix()
    {
        return $this->dateupdateoffreprix;
    }

    /**
     * Set etatoffreprix
     *
     * @param string $etatoffreprix
     *
     * @return HdOffrePrix
     */
    public function setEtatoffreprix($etatoffreprix)
    {
        $this->etatoffreprix = $etatoffreprix;

        return $this;
    }

    /**
     * Get etatoffreprix
     *
     * @return string
     */
    public function getEtatoffreprix()
    {
        return $this->etatoffreprix;
    }

    /**
     * Set txtcoderefus
     *
     * @param string $txtcoderefus
     *
     * @return HdOffrePrix
     */
    public function setTxtcoderefus($txtcoderefus)
    {
        $this->txtcoderefus = $txtcoderefus;

        return $this;
    }

    /**
     * Get txtcoderefus
     *
     * @return string
     */
    public function getTxtcoderefus()
    {
        return $this->txtcoderefus;
    }

    /**
     * Set comment
     *
     * @param string $comment
     *
     * @return HdOffrePrix
     */
    public function setComment($comment)
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * Get comment
     *
     * @return string
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * Set remarqueforcage
     *
     * @param string $remarqueforcage
     *
     * @return HdOffrePrix
     */
    public function setRemarqueforcage($remarqueforcage)
    {
        $this->remarqueforcage = $remarqueforcage;

        return $this;
    }

    /**
     * Get remarqueforcage
     *
     * @return string
     */
    public function getRemarqueforcage()
    {
        return $this->remarqueforcage;
    }

    /**
     * Set idfkrfq
     *
     * @param integer $idfkrfq
     *
     * @return HdOffrePrix
     */
    public function setIdfkrfq($idfkrfq)
    {
        $this->idfkrfq = $idfkrfq;

        return $this;
    }

    /**
     * Get idfkrfq
     *
     * @return integer
     */
    public function getIdfkrfq()
    {
        return $this->idfkrfq;
    }

    /**
     * Set idfksupplier
     *
     * @param integer $idfksupplier
     *
     * @return HdOffrePrix
     */
    public function setIdfksupplier($idfksupplier)
    {
        $this->idfksupplier = $idfksupplier;

        return $this;
    }

    /**
     * Get idfksupplier
     *
     * @return integer
     */
    public function getIdfksupplier()
    {
        return $this->idfksupplier;
    }
}
