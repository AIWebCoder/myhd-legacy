<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PDecoupeForme
 *
 * @ORM\Table(name="p_decoupe_forme", indexes={@ORM\Index(name="id_categorie", columns={"id_categorie"})})
 * @ORM\Entity
 */
class PDecoupeForme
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
     * @ORM\Column(name="num_forme", type="string", length=255, nullable=false)
     */
    private $numForme;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=255, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="format", type="string", length=255, nullable=true)
     */
    private $format;

    /**
     * @var string
     *
     * @ORM\Column(name="emplacement", type="string", length=255, nullable=true)
     */
    private $emplacement;

    /**
     * @var string
     *
     * @ORM\Column(name="prix", type="string", length=45, nullable=true)
     */
    private $prix;

    /**
     * @var string
     *
     * @ORM\Column(name="mots_cles", type="string", length=255, nullable=true)
     */
    private $motsCles;

    /**
     * @var integer
     *
     * @ORM\Column(name="nb_pose", type="integer", nullable=true)
     */
    private $nbPose;

    /**
     * @var string
     *
     * @ORM\Column(name="num_dossier", type="string", length=255, nullable=true)
     */
    private $numDossier;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string", length=255, nullable=true)
     */
    private $description;

    /**
     * @var boolean
     *
     * @ORM\Column(name="favori", type="boolean", nullable=false)
     */
    private $favori = '0';

    /**
     * @var \Admin\Entity\PDecoupeCategorie
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PDecoupeCategorie")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_categorie", referencedColumnName="id")
     * })
     */
    private $idCategorie;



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
     * Set numForme
     *
     * @param string $numForme
     *
     * @return PDecoupeForme
     */
    public function setNumForme($numForme)
    {
        $this->numForme = $numForme;

        return $this;
    }

    /**
     * Get numForme
     *
     * @return string
     */
    public function getNumForme()
    {
        return $this->numForme;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return PDecoupeForme
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set format
     *
     * @param string $format
     *
     * @return PDecoupeForme
     */
    public function setFormat($format)
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Get format
     *
     * @return string
     */
    public function getFormat()
    {
        return $this->format;
    }

    /**
     * Set emplacement
     *
     * @param string $emplacement
     *
     * @return PDecoupeForme
     */
    public function setEmplacement($emplacement)
    {
        $this->emplacement = $emplacement;

        return $this;
    }

    /**
     * Get emplacement
     *
     * @return string
     */
    public function getEmplacement()
    {
        return $this->emplacement;
    }

    /**
     * Set prix
     *
     * @param string $prix
     *
     * @return PDecoupeForme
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
     * Set motsCles
     *
     * @param string $motsCles
     *
     * @return PDecoupeForme
     */
    public function setMotsCles($motsCles)
    {
        $this->motsCles = $motsCles;

        return $this;
    }

    /**
     * Get motsCles
     *
     * @return string
     */
    public function getMotsCles()
    {
        return $this->motsCles;
    }

    /**
     * Set nbPose
     *
     * @param integer $nbPose
     *
     * @return PDecoupeForme
     */
    public function setNbPose($nbPose)
    {
        $this->nbPose = $nbPose;

        return $this;
    }

    /**
     * Get nbPose
     *
     * @return integer
     */
    public function getNbPose()
    {
        return $this->nbPose;
    }

    /**
     * Set numDossier
     *
     * @param string $numDossier
     *
     * @return PDecoupeForme
     */
    public function setNumDossier($numDossier)
    {
        $this->numDossier = $numDossier;

        return $this;
    }

    /**
     * Get numDossier
     *
     * @return string
     */
    public function getNumDossier()
    {
        return $this->numDossier;
    }

    /**
     * Set description
     *
     * @param string $description
     *
     * @return PDecoupeForme
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set favori
     *
     * @param boolean $favori
     *
     * @return PDecoupeForme
     */
    public function setFavori($favori)
    {
        $this->favori = $favori;

        return $this;
    }

    /**
     * Get favori
     *
     * @return boolean
     */
    public function getFavori()
    {
        return $this->favori;
    }

    /**
     * Set idCategorie
     *
     * @param \Admin\Entity\PDecoupeCategorie $idCategorie
     *
     * @return PDecoupeForme
     */
    public function setIdCategorie(\Admin\Entity\PDecoupeCategorie $idCategorie = null)
    {
        $this->idCategorie = $idCategorie;

        return $this;
    }

    /**
     * Get idCategorie
     *
     * @return \Admin\Entity\PDecoupeCategorie
     */
    public function getIdCategorie()
    {
        return $this->idCategorie;
    }
}
