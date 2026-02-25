<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdContactLivraison
 *
 * @ORM\Table(name="hd_contact_livraison", indexes={@ORM\Index(name="idcontact", columns={"idcontact"}), @ORM\Index(name="idadresse", columns={"idadresse"})})
 * @ORM\Entity
 */
class HdContactLivraison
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
     * @var \Admin\Entity\HdAdresseLivraison
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdAdresseLivraison")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idadresse", referencedColumnName="id")
     * })
     */
    private $idadresse;

    /**
     * @var \Admin\Entity\Contact
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Contact")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idcontact", referencedColumnName="idContact")
     * })
     */
    private $idcontact;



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
     * Set idadresse
     *
     * @param \Admin\Entity\HdAdresseLivraison $idadresse
     *
     * @return HdContactLivraison
     */
    public function setIdadresse(\Admin\Entity\HdAdresseLivraison $idadresse = null)
    {
        $this->idadresse = $idadresse;

        return $this;
    }

    /**
     * Get idadresse
     *
     * @return \Admin\Entity\HdAdresseLivraison
     */
    public function getIdadresse()
    {
        return $this->idadresse;
    }

    /**
     * Set idcontact
     *
     * @param \Admin\Entity\Contact $idcontact
     *
     * @return HdContactLivraison
     */
    public function setIdcontact(\Admin\Entity\Contact $idcontact = null)
    {
        $this->idcontact = $idcontact;

        return $this;
    }

    /**
     * Get idcontact
     *
     * @return \Admin\Entity\Contact
     */
    public function getIdcontact()
    {
        return $this->idcontact;
    }
}
