<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdExpeditionCmdHasAdress
 *
 * @ORM\Table(name="hd_expedition_cmd_has_adress", indexes={@ORM\Index(name="id_cmd_has_adresse", columns={"id_cmd_has_adresse"})})
 * @ORM\Entity
 */
class HdExpeditionCmdHasAdress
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
     * @ORM\Column(name="quantite", type="string", length=255, nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="transporteur", type="string", length=255, nullable=true)
     */
    private $transporteur;

    /**
     * @var string
     *
     * @ORM\Column(name="num_BL", type="string", length=255, nullable=true)
     */
    private $numBl;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_expidition", type="datetime", nullable=true)
     */
    private $dateExpidition;

    /**
     * @var \Admin\Entity\HdCommandeHasAdresseLivraison
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdCommandeHasAdresseLivraison")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_cmd_has_adresse", referencedColumnName="id")
     * })
     */
    private $idCmdHasAdresse;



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
     * Set quantite
     *
     * @param string $quantite
     *
     * @return HdExpeditionCmdHasAdress
     */
    public function setQuantite($quantite)
    {
        $this->quantite = $quantite;

        return $this;
    }

    /**
     * Get quantite
     *
     * @return string
     */
    public function getQuantite()
    {
        return $this->quantite;
    }

    /**
     * Set transporteur
     *
     * @param string $transporteur
     *
     * @return HdExpeditionCmdHasAdress
     */
    public function setTransporteur($transporteur)
    {
        $this->transporteur = $transporteur;

        return $this;
    }

    /**
     * Get transporteur
     *
     * @return string
     */
    public function getTransporteur()
    {
        return $this->transporteur;
    }

    /**
     * Set numBl
     *
     * @param string $numBl
     *
     * @return HdExpeditionCmdHasAdress
     */
    public function setNumBl($numBl)
    {
        $this->numBl = $numBl;

        return $this;
    }

    /**
     * Get numBl
     *
     * @return string
     */
    public function getNumBl()
    {
        return $this->numBl;
    }

    /**
     * Set dateExpidition
     *
     * @param \DateTime $dateExpidition
     *
     * @return HdExpeditionCmdHasAdress
     */
    public function setDateExpidition($dateExpidition)
    {
        $this->dateExpidition = $dateExpidition;

        return $this;
    }

    /**
     * Get dateExpidition
     *
     * @return \DateTime
     */
    public function getDateExpidition()
    {
        return $this->dateExpidition;
    }

    /**
     * Set idCmdHasAdresse
     *
     * @param \Admin\Entity\HdCommandeHasAdresseLivraison $idCmdHasAdresse
     *
     * @return HdExpeditionCmdHasAdress
     */
    public function setIdCmdHasAdresse(\Admin\Entity\HdCommandeHasAdresseLivraison $idCmdHasAdresse = null)
    {
        $this->idCmdHasAdresse = $idCmdHasAdresse;

        return $this;
    }

    /**
     * Get idCmdHasAdresse
     *
     * @return \Admin\Entity\HdCommandeHasAdresseLivraison
     */
    public function getIdCmdHasAdresse()
    {
        return $this->idCmdHasAdresse;
    }
}
