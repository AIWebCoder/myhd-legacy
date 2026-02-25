<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdCommandeHasAdresseLivraison
 *
 * @ORM\Table(name="hd_commande_has_adresse_livraison", indexes={@ORM\Index(name="id_adresse_livraison", columns={"id_adresse_livraison"}), @ORM\Index(name="id_commande", columns={"id_commande"}), @ORM\Index(name="id", columns={"id"}), @ORM\Index(name="idbl", columns={"idbl"}), @ORM\Index(name="id_contact", columns={"id_contact"})})
 * @ORM\Entity
 */
class HdCommandeHasAdresseLivraison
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
     * @var integer
     *
     * @ORM\Column(name="quantite", type="integer", nullable=false)
     */
    private $quantite;

    /**
     * @var integer
     *
     * @ORM\Column(name="idbl", type="integer", nullable=true)
     */
    private $idbl;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateprevue", type="datetime", nullable=true)
     */
    private $dateprevue;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateexpedie", type="datetime", nullable=true)
     */
    private $dateexpedie;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="daterecu", type="datetime", nullable=true)
     */
    private $daterecu;

    /**
     * @var string
     *
     * @ORM\Column(name="etatexpdie", type="string", length=255, nullable=true)
     */
    private $etatexpdie;

    /**
     * @var string
     *
     * @ORM\Column(name="idcustomer", type="string", length=255, nullable=true)
     */
    private $idcustomer;

    /**
     * @var string
     *
     * @ORM\Column(name="Transporteur", type="string", length=255, nullable=true)
     */
    private $transporteur;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite_expedie", type="integer", nullable=true)
     */
    private $quantiteExpedie;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite_recu", type="integer", nullable=true)
     */
    private $quantiteRecu;

    /**
     * @var string
     *
     * @ORM\Column(name="txtcontact", type="string", length=255, nullable=true)
     */
    private $txtcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="blfournisseur", type="string", length=255, nullable=true)
     */
    private $blfournisseur;

    /**
     * @var \Admin\Entity\HdAdresseLivraison
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdAdresseLivraison")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_adresse_livraison", referencedColumnName="id")
     * })
     */
    private $idAdresseLivraison;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_commande", referencedColumnName="idJob")
     * })
     */
    private $idCommande;

    /**
     * @var \Admin\Entity\Contact
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Contact")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_contact", referencedColumnName="idContact")
     * })
     */
    private $idContact;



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
     * @param integer $quantite
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setQuantite($quantite)
    {
        $this->quantite = $quantite;

        return $this;
    }

    /**
     * Get quantite
     *
     * @return integer
     */
    public function getQuantite()
    {
        return $this->quantite;
    }

    /**
     * Set idbl
     *
     * @param integer $idbl
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setIdbl($idbl)
    {
        $this->idbl = $idbl;

        return $this;
    }

    /**
     * Get idbl
     *
     * @return integer
     */
    public function getIdbl()
    {
        return $this->idbl;
    }

    /**
     * Set dateprevue
     *
     * @param \DateTime $dateprevue
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setDateprevue($dateprevue)
    {
        $this->dateprevue = $dateprevue;

        return $this;
    }

    /**
     * Get dateprevue
     *
     * @return \DateTime
     */
    public function getDateprevue()
    {
        return $this->dateprevue;
    }

    /**
     * Set dateexpedie
     *
     * @param \DateTime $dateexpedie
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setDateexpedie($dateexpedie)
    {
        $this->dateexpedie = $dateexpedie;

        return $this;
    }

    /**
     * Get dateexpedie
     *
     * @return \DateTime
     */
    public function getDateexpedie()
    {
        return $this->dateexpedie;
    }

    /**
     * Set daterecu
     *
     * @param \DateTime $daterecu
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setDaterecu($daterecu)
    {
        $this->daterecu = $daterecu;

        return $this;
    }

    /**
     * Get daterecu
     *
     * @return \DateTime
     */
    public function getDaterecu()
    {
        return $this->daterecu;
    }

    /**
     * Set etatexpdie
     *
     * @param string $etatexpdie
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setEtatexpdie($etatexpdie)
    {
        $this->etatexpdie = $etatexpdie;

        return $this;
    }

    /**
     * Get etatexpdie
     *
     * @return string
     */
    public function getEtatexpdie()
    {
        return $this->etatexpdie;
    }

    /**
     * Set idcustomer
     *
     * @param string $idcustomer
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setIdcustomer($idcustomer)
    {
        $this->idcustomer = $idcustomer;

        return $this;
    }

    /**
     * Get idcustomer
     *
     * @return string
     */
    public function getIdcustomer()
    {
        return $this->idcustomer;
    }

    /**
     * Set transporteur
     *
     * @param string $transporteur
     *
     * @return HdCommandeHasAdresseLivraison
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
     * Set quantiteExpedie
     *
     * @param integer $quantiteExpedie
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setQuantiteExpedie($quantiteExpedie)
    {
        $this->quantiteExpedie = $quantiteExpedie;

        return $this;
    }

    /**
     * Get quantiteExpedie
     *
     * @return integer
     */
    public function getQuantiteExpedie()
    {
        return $this->quantiteExpedie;
    }

    /**
     * Set quantiteRecu
     *
     * @param integer $quantiteRecu
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setQuantiteRecu($quantiteRecu)
    {
        $this->quantiteRecu = $quantiteRecu;

        return $this;
    }

    /**
     * Get quantiteRecu
     *
     * @return integer
     */
    public function getQuantiteRecu()
    {
        return $this->quantiteRecu;
    }

    /**
     * Set txtcontact
     *
     * @param string $txtcontact
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setTxtcontact($txtcontact)
    {
        $this->txtcontact = $txtcontact;

        return $this;
    }

    /**
     * Get txtcontact
     *
     * @return string
     */
    public function getTxtcontact()
    {
        return $this->txtcontact;
    }

    /**
     * Set blfournisseur
     *
     * @param string $blfournisseur
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setBlfournisseur($blfournisseur)
    {
        $this->blfournisseur = $blfournisseur;

        return $this;
    }

    /**
     * Get blfournisseur
     *
     * @return string
     */
    public function getBlfournisseur()
    {
        return $this->blfournisseur;
    }

    /**
     * Set idAdresseLivraison
     *
     * @param \Admin\Entity\HdAdresseLivraison $idAdresseLivraison
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setIdAdresseLivraison(\Admin\Entity\HdAdresseLivraison $idAdresseLivraison = null)
    {
        $this->idAdresseLivraison = $idAdresseLivraison;

        return $this;
    }

    /**
     * Get idAdresseLivraison
     *
     * @return \Admin\Entity\HdAdresseLivraison
     */
    public function getIdAdresseLivraison()
    {
        return $this->idAdresseLivraison;
    }

    /**
     * Set idCommande
     *
     * @param \Admin\Entity\Job $idCommande
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setIdCommande(\Admin\Entity\Job $idCommande = null)
    {
        $this->idCommande = $idCommande;

        return $this;
    }

    /**
     * Get idCommande
     *
     * @return \Admin\Entity\Job
     */
    public function getIdCommande()
    {
        return $this->idCommande;
    }

    /**
     * Set idContact
     *
     * @param \Admin\Entity\Contact $idContact
     *
     * @return HdCommandeHasAdresseLivraison
     */
    public function setIdContact(\Admin\Entity\Contact $idContact = null)
    {
        $this->idContact = $idContact;

        return $this;
    }

    /**
     * Get idContact
     *
     * @return \Admin\Entity\Contact
     */
    public function getIdContact()
    {
        return $this->idContact;
    }
}
