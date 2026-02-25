<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PDecoupeCategorie
 *
 * @ORM\Table(name="p_decoupe_categorie", indexes={@ORM\Index(name="id_parent", columns={"id_parent"})})
 * @ORM\Entity
 */
class PDecoupeCategorie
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
     * @ORM\Column(name="nom", type="string", length=255, nullable=false)
     */
    private $nom;

    /**
     * @var \Admin\Entity\PDecoupeCategorie
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PDecoupeCategorie")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_parent", referencedColumnName="id")
     * })
     */
    private $idParent;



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
     * Set nom
     *
     * @param string $nom
     *
     * @return PDecoupeCategorie
     */
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get nom
     *
     * @return string
     */
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set idParent
     *
     * @param \Admin\Entity\PDecoupeCategorie $idParent
     *
     * @return PDecoupeCategorie
     */
    public function setIdParent(\Admin\Entity\PDecoupeCategorie $idParent = null)
    {
        $this->idParent = $idParent;

        return $this;
    }

    /**
     * Get idParent
     *
     * @return \Admin\Entity\PDecoupeCategorie
     */
    public function getIdParent()
    {
        return $this->idParent;
    }
}
