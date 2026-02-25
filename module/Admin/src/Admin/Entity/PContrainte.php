<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PContrainte
 *
 * @ORM\Table(name="p_contrainte", indexes={@ORM\Index(name="fk_p_contrainte_p_tache1_idx", columns={"id_tache"})})
 * @ORM\Entity
 */
class PContrainte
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
     * @ORM\Column(name="type", type="string", length=245, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="libelle", type="string", length=245, nullable=true)
     */
    private $libelle;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_contrainte", type="datetime", nullable=true)
     */
    private $dateContrainte;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_auto", type="boolean", nullable=true)
     */
    private $isAuto;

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
     * Set type
     *
     * @param string $type
     *
     * @return PContrainte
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
     * Set libelle
     *
     * @param string $libelle
     *
     * @return PContrainte
     */
    public function setLibelle($libelle)
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * Get libelle
     *
     * @return string
     */
    public function getLibelle()
    {
        return $this->libelle;
    }

    /**
     * Set dateContrainte
     *
     * @param \DateTime $dateContrainte
     *
     * @return PContrainte
     */
    public function setDateContrainte($dateContrainte)
    {
        $this->dateContrainte = $dateContrainte;

        return $this;
    }

    /**
     * Get dateContrainte
     *
     * @return \DateTime
     */
    public function getDateContrainte()
    {
        return $this->dateContrainte;
    }

    /**
     * Set isAuto
     *
     * @param boolean $isAuto
     *
     * @return PContrainte
     */
    public function setIsAuto($isAuto)
    {
        $this->isAuto = $isAuto;

        return $this;
    }

    /**
     * Get isAuto
     *
     * @return boolean
     */
    public function getIsAuto()
    {
        return $this->isAuto;
    }

    /**
     * Set idTache
     *
     * @param \Admin\Entity\PTache $idTache
     *
     * @return PContrainte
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
