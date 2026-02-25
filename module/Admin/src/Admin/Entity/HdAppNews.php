<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdAppNews
 *
 * @ORM\Table(name="hd_app_news")
 * @ORM\Entity
 */
class HdAppNews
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
     * @ORM\Column(name="code", type="string", length=225, nullable=true)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="titre", type="string", length=225, nullable=true)
     */
    private $titre;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=225, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="sonorisation", type="string", length=225, nullable=true)
     */
    private $sonorisation;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="text", length=65535, nullable=true)
     */
    private $description;

    /**
     * @var string
     *
     * @ORM\Column(name="images", type="string", length=225, nullable=true)
     */
    private $images;

    /**
     * @var string
     *
     * @ORM\Column(name="video", type="string", length=225, nullable=true)
     */
    private $video;

    /**
     * @var string
     *
     * @ORM\Column(name="files", type="string", length=225, nullable=true)
     */
    private $files;

    /**
     * @var integer
     *
     * @ORM\Column(name="etat", type="integer", nullable=false)
     */
    private $etat;
    /**
     * @var boolean
     *
     * @ORM\Column(name="isActifMyHd", type="string", nullable=true)
     */
    private $isactifmyhd = '0';
    

    /**
     * @var integer
     *
     * @ORM\Column(name="IsActifClients", type="integer", nullable=true)
     */
    private $IsActifClients;
    
    /**
     * @var integer
     *
     * @ORM\Column(name="IsActifFournisseurs", type="integer", nullable=true)
     */
    private $IsActifFournisseurs;
    
    /**
     * @var integer
     *
     * @ORM\Column(name="IsActifAutres", type="integer", nullable=true)
     */
    private $IsActifAutres;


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
     * Set code
     *
     * @param string $code
     *
     * @return HdAppNews
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set titre
     *
     * @param string $titre
     *
     * @return HdAppNews
     */
    public function setTitre($titre)
    {
        $this->titre = $titre;

        return $this;
    }

    /**
     * Get titre
     *
     * @return string
     */
    public function getTitre()
    {
        return $this->titre;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return HdAppNews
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
     * Set sonorisation
     *
     * @param string $sonorisation
     *
     * @return HdAppNews
     */
    public function setSonorisation($sonorisation)
    {
        $this->sonorisation = $sonorisation;

        return $this;
    }

    /**
     * Get sonorisation
     *
     * @return string
     */
    public function getSonorisation()
    {
        return $this->sonorisation;
    }

    /**
     * Set description
     *
     * @param string $description
     *
     * @return HdAppNews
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
     * Set images
     *
     * @param string $images
     *
     * @return HdAppNews
     */
    public function setImages($images)
    {
        $this->images = $images;

        return $this;
    }

    /**
     * Get images
     *
     * @return string
     */
    public function getImages()
    {
        return $this->images;
    }

    /**
     * Set video
     *
     * @param string $video
     *
     * @return HdAppNews
     */
    public function setVideo($video)
    {
        $this->video = $video;

        return $this;
    }

    /**
     * Get video
     *
     * @return string
     */
    public function getVideo()
    {
        return $this->video;
    }

    /**
     * Set files
     *
     * @param string $files
     *
     * @return HdAppNews
     */
    public function setFiles($files)
    {
        $this->files = $files;

        return $this;
    }

    /**
     * Get files
     *
     * @return string
     */
    public function getFiles()
    {
        return $this->files;
    }

    /**
     * Set etat
     *
     * @param integer $etat
     *
     * @return HdAppNews
     */
    public function setEtat($etat)
    {
        $this->etat = $etat;

        return $this;
    }

    /**
     * Get etat
     *
     * @return integer
     */
    public function getEtat()
    {
        return $this->etat;
    }
    
    /**
     * Set isactifmyhd
     *
     * @param string $isactifmyhd
     *
     * @return HdAppNews
     */
    public function setIsactifmyhd($isactifmyhd)
    {
        $this->isactifmyhd = $isactifmyhd;
        
        return $this;
    }
    
    /**
     * Get isactifmyhd
     *
     * @return boolean
     */
    public function getIsactifmyhd()
    {
        return $this->isactifmyhd;
    }
    
    /**
     * Get IsActifClients
     *
     * @return integer
     */
    public function getIsActifClients()
    {
        return $this->IsActifClients;
    }
    
    /**
     * Set IsActifClients
     *
     * @param integer $IsActifClients
     *
     * @return HdAppNews
     */
    public function setIsActifClients($IsActifClients)
    {
        $this->IsActifClients = $IsActifClients;
        
        return $this;
    }
    
    
    /**
     * Get IsActifFournisseurs
     *
     * @return integer
     */
    public function getIsActifFournisseurs()
    {
        return $this->IsActifFournisseurs;
    }
    
    /**
     * Set IsActifFournisseurs
     *
     * @param integer $IsActifFournisseurs
     *
     * @return HdAppNews
     */
    public function setIsActifFournisseurs($IsActifFournisseurs)
    {
        $this->IsActifFournisseurs = $IsActifFournisseurs;
        
        return $this;
    }
    
    
    /**
     * Get IsActifAutres
     *
     * @return integer
     */
    public function getIsActifAutres()
    {
        return $this->IsActifAutres;
    }
    
    /**
     * Set IsActifAutres
     *
     * @param integer $IsActifAutres
     *
     * @return HdAppNews
     */
    public function setIsActifAutres($IsIsActifAutres)
    {
        $this->IsActifAutres = $IsIsActifAutres;
        
        return $this;
    }
    
}
