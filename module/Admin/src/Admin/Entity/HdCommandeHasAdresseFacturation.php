<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdCommandeHasAdresseFacturation
 *
 * @ORM\Table(name="hd_commande_has_adresse_facturation", indexes={@ORM\Index(name="id_adresse_facturation", columns={"id_adresse_facturation"}), @ORM\Index(name="id_commande", columns={"id_commande"}), @ORM\Index(name="id", columns={"id"}), @ORM\Index(name="id_contact", columns={"id_contact"})})
 * @ORM\Entity
 */
class HdCommandeHasAdresseFacturation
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
     * @ORM\Column(name="idcustomer", type="string", length=255, nullable=true)
     */
    private $idcustomer;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_contact", type="bigint", nullable=true)
     */
    private $idContact;

    /**
     * @var \Admin\Entity\HdAdresseLivraison
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdAdresseLivraison")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_adresse_facturation", referencedColumnName="id")
     * })
     */
    private $idAdresseFacturation;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set idcustomer
     *
     * @param string $idcustomer
     *
     * @return HdCommandeHasAdresseFacturation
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
     * Set idContact
     *
     * @param integer $idContact
     *
     * @return HdCommandeHasAdresseFacturation
     */
    public function setIdContact($idContact)
    {
        $this->idContact = $idContact;

        return $this;
    }

    /**
     * Get idContact
     *
     * @return integer
     */
    public function getIdContact()
    {
        return $this->idContact;
    }

    /**
     * Set idAdresseFacturation
     *
     * @param \Admin\Entity\HdAdresseLivraison $idAdresseFacturation
     *
     * @return HdCommandeHasAdresseFacturation
     */
    public function setIdAdresseFacturation(\Admin\Entity\HdAdresseLivraison $idAdresseFacturation = null)
    {
        $this->idAdresseFacturation = $idAdresseFacturation;

        return $this;
    }

    /**
     * Get idAdresseFacturation
     *
     * @return \Admin\Entity\HdAdresseLivraison
     */
    public function getIdAdresseFacturation()
    {
        return $this->idAdresseFacturation;
    }

    /**
     * Set idCommande
     *
     * @param \Admin\Entity\Job $idCommande
     *
     * @return HdCommandeHasAdresseFacturation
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
}
