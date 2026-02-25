<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdConfCommission
 *
 * @ORM\Table(name="hd_conf_commission", indexes={@ORM\Index(name="idSupplier", columns={"idSupplier"})})
 * @ORM\Entity
 */
class HdConfCommission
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
     * @var string
     *
     * @ORM\Column(name="tauxVente", type="string", length=45, nullable=true)
     */
    private $tauxvente;

    /**
     * @var string
     *
     * @ORM\Column(name="tauxVenteHorsPao", type="string", length=45, nullable=true)
     */
    private $tauxventehorspao;

    /**
     * @var string
     *
     * @ORM\Column(name="TauxAchat", type="string", length=45, nullable=true)
     */
    private $tauxachat;

    /**
     * @var string
     *
     * @ORM\Column(name="TauxMarge", type="string", length=45, nullable=true)
     */
    private $tauxmarge;

    /**
     * @var string
     *
     * @ORM\Column(name="TauxMargeHorsPao", type="string", length=45, nullable=true)
     */
    private $tauxmargehorspao;

    /**
     * @var string
     *
     * @ORM\Column(name="fixe", type="string", length=45, nullable=true)
     */
    private $fixe;

    /**
     * @var string
     *
     * @ORM\Column(name="delaiPaiement", type="string", length=55, nullable=false)
     */
    private $delaipaiement = '0';

    /**
     * @var \Admin\Entity\HdSupplier
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdSupplier")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idSupplier", referencedColumnName="id")
     * })
     */
    private $idsupplier;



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
     * Set tauxvente
     *
     * @param string $tauxvente
     *
     * @return HdConfCommission
     */
    public function setTauxvente($tauxvente)
    {
        $this->tauxvente = $tauxvente;

        return $this;
    }

    /**
     * Get tauxvente
     *
     * @return string
     */
    public function getTauxvente()
    {
        return $this->tauxvente;
    }

    /**
     * Set tauxventehorspao
     *
     * @param string $tauxventehorspao
     *
     * @return HdConfCommission
     */
    public function setTauxventehorspao($tauxventehorspao)
    {
        $this->tauxventehorspao = $tauxventehorspao;

        return $this;
    }

    /**
     * Get tauxventehorspao
     *
     * @return string
     */
    public function getTauxventehorspao()
    {
        return $this->tauxventehorspao;
    }

    /**
     * Set tauxachat
     *
     * @param string $tauxachat
     *
     * @return HdConfCommission
     */
    public function setTauxachat($tauxachat)
    {
        $this->tauxachat = $tauxachat;

        return $this;
    }

    /**
     * Get tauxachat
     *
     * @return string
     */
    public function getTauxachat()
    {
        return $this->tauxachat;
    }

    /**
     * Set tauxmarge
     *
     * @param string $tauxmarge
     *
     * @return HdConfCommission
     */
    public function setTauxmarge($tauxmarge)
    {
        $this->tauxmarge = $tauxmarge;

        return $this;
    }

    /**
     * Get tauxmarge
     *
     * @return string
     */
    public function getTauxmarge()
    {
        return $this->tauxmarge;
    }

    /**
     * Set tauxmargehorspao
     *
     * @param string $tauxmargehorspao
     *
     * @return HdConfCommission
     */
    public function setTauxmargehorspao($tauxmargehorspao)
    {
        $this->tauxmargehorspao = $tauxmargehorspao;

        return $this;
    }

    /**
     * Get tauxmargehorspao
     *
     * @return string
     */
    public function getTauxmargehorspao()
    {
        return $this->tauxmargehorspao;
    }

    /**
     * Set fixe
     *
     * @param string $fixe
     *
     * @return HdConfCommission
     */
    public function setFixe($fixe)
    {
        $this->fixe = $fixe;

        return $this;
    }

    /**
     * Get fixe
     *
     * @return string
     */
    public function getFixe()
    {
        return $this->fixe;
    }

    /**
     * Set delaipaiement
     *
     * @param string $delaipaiement
     *
     * @return HdConfCommission
     */
    public function setDelaipaiement($delaipaiement)
    {
        $this->delaipaiement = $delaipaiement;

        return $this;
    }

    /**
     * Get delaipaiement
     *
     * @return string
     */
    public function getDelaipaiement()
    {
        return $this->delaipaiement;
    }

    /**
     * Set idsupplier
     *
     * @param \Admin\Entity\HdSupplier $idsupplier
     *
     * @return HdConfCommission
     */
    public function setIdsupplier(\Admin\Entity\HdSupplier $idsupplier = null)
    {
        $this->idsupplier = $idsupplier;

        return $this;
    }

    /**
     * Get idsupplier
     *
     * @return \Admin\Entity\HdSupplier
     */
    public function getIdsupplier()
    {
        return $this->idsupplier;
    }
}
