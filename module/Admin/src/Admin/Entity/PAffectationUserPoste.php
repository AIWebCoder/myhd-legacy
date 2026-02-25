<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PAffectationUserPoste
 *
 * @ORM\Table(name="p_affectation_user_poste", indexes={@ORM\Index(name="fk_p_affectaion_user1_idx", columns={"id_user"}), @ORM\Index(name="fk_p_affectaion_sp_poste1_idx", columns={"id_poste"})})
 * @ORM\Entity
 */
class PAffectationUserPoste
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
     * @var \DateTime
     *
     * @ORM\Column(name="date_debut", type="datetime", nullable=true)
     */
    private $dateDebut;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_fin", type="datetime", nullable=true)
     */
    private $dateFin;

    /**
     * @var integer
     *
     * @ORM\Column(name="numJour", type="integer", nullable=true)
     */
    private $numjour;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateJour", type="date", nullable=true)
     */
    private $datejour;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_default_config", type="boolean", nullable=false)
     */
    private $isDefaultConfig = '0';

    /**
     * @var \Admin\Entity\SpPoste
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\SpPoste")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_poste", referencedColumnName="id")
     * })
     */
    private $idPoste;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_user", referencedColumnName="idUser")
     * })
     */
    private $idUser;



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
     * Set dateDebut
     *
     * @param \DateTime $dateDebut
     *
     * @return PAffectationUserPoste
     */
    public function setDateDebut($dateDebut)
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    /**
     * Get dateDebut
     *
     * @return \DateTime
     */
    public function getDateDebut()
    {
        return $this->dateDebut;
    }

    /**
     * Set dateFin
     *
     * @param \DateTime $dateFin
     *
     * @return PAffectationUserPoste
     */
    public function setDateFin($dateFin)
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    /**
     * Get dateFin
     *
     * @return \DateTime
     */
    public function getDateFin()
    {
        return $this->dateFin;
    }

    /**
     * Set numjour
     *
     * @param integer $numjour
     *
     * @return PAffectationUserPoste
     */
    public function setNumjour($numjour)
    {
        $this->numjour = $numjour;

        return $this;
    }

    /**
     * Get numjour
     *
     * @return integer
     */
    public function getNumjour()
    {
        return $this->numjour;
    }

    /**
     * Set datejour
     *
     * @param \DateTime $datejour
     *
     * @return PAffectationUserPoste
     */
    public function setDatejour($datejour)
    {
        $this->datejour = $datejour;

        return $this;
    }

    /**
     * Get datejour
     *
     * @return \DateTime
     */
    public function getDatejour()
    {
        return $this->datejour;
    }

    /**
     * Set isDefaultConfig
     *
     * @param boolean $isDefaultConfig
     *
     * @return PAffectationUserPoste
     */
    public function setIsDefaultConfig($isDefaultConfig)
    {
        $this->isDefaultConfig = $isDefaultConfig;

        return $this;
    }

    /**
     * Get isDefaultConfig
     *
     * @return boolean
     */
    public function getIsDefaultConfig()
    {
        return $this->isDefaultConfig;
    }

    /**
     * Set idPoste
     *
     * @param \Admin\Entity\SpPoste $idPoste
     *
     * @return PAffectationUserPoste
     */
    public function setIdPoste(\Admin\Entity\SpPoste $idPoste = null)
    {
        $this->idPoste = $idPoste;

        return $this;
    }

    /**
     * Get idPoste
     *
     * @return \Admin\Entity\SpPoste
     */
    public function getIdPoste()
    {
        return $this->idPoste;
    }

    /**
     * Set idUser
     *
     * @param \Admin\Entity\User $idUser
     *
     * @return PAffectationUserPoste
     */
    public function setIdUser(\Admin\Entity\User $idUser = null)
    {
        $this->idUser = $idUser;

        return $this;
    }

    /**
     * Get idUser
     *
     * @return \Admin\Entity\User
     */
    public function getIdUser()
    {
        return $this->idUser;
    }
}
