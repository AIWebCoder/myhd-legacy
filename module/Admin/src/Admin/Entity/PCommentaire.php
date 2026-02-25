<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PCommentaire
 *
 * @ORM\Table(name="p_commentaire", indexes={@ORM\Index(name="fk_p_commentaire_p_tache1_idx", columns={"id_tache"})})
 * @ORM\Entity
 */
class PCommentaire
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
     * @ORM\Column(name="contenu", type="text", length=65535, nullable=true)
     */
    private $contenu;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_creation", type="datetime", nullable=true)
     */
    private $dateCreation;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_alert", type="boolean", nullable=true)
     */
    private $isAlert;

    /**
     * @var \Admin\Entity\PTache
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PTache")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tache", referencedColumnName="id")
     * })
     */
    private $idTache;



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
     * Set contenu
     *
     * @param string $contenu
     *
     * @return PCommentaire
     */
    public function setContenu($contenu)
    {
        $this->contenu = $contenu;

        return $this;
    }

    /**
     * Get contenu
     *
     * @return string
     */
    public function getContenu()
    {
        return $this->contenu;
    }

    /**
     * Set dateCreation
     *
     * @param \DateTime $dateCreation
     *
     * @return PCommentaire
     */
    public function setDateCreation($dateCreation)
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    /**
     * Get dateCreation
     *
     * @return \DateTime
     */
    public function getDateCreation()
    {
        return $this->dateCreation;
    }

    /**
     * Set isAlert
     *
     * @param boolean $isAlert
     *
     * @return PCommentaire
     */
    public function setIsAlert($isAlert)
    {
        $this->isAlert = $isAlert;

        return $this;
    }

    /**
     * Get isAlert
     *
     * @return boolean
     */
    public function getIsAlert()
    {
        return $this->isAlert;
    }

    /**
     * Set idTache
     *
     * @param \Admin\Entity\PTache $idTache
     *
     * @return PCommentaire
     */
    public function setIdTache(\Admin\Entity\PTache $idTache = null)
    {
        $this->idTache = $idTache;

        return $this;
    }

    /**
     * Get idTache
     *
     * @return \Admin\Entity\PTache
     */
    public function getIdTache()
    {
        return $this->idTache;
    }
}
