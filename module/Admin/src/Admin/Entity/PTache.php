<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PTache
 *
 * @ORM\Table(name="p_tache", indexes={@ORM\Index(name="fk_p_tache_p_tache1_idx", columns={"id_parent"}), @ORM\Index(name="fk_p_tache_p_tache2_idx", columns={"id_successeur"}), @ORM\Index(name="fk_p_tache_sp_poste1_idx", columns={"id_poste"}), @ORM\Index(name="fk_p_tache_job1_idx", columns={"id_job"}), @ORM\Index(name="id", columns={"id"}), @ORM\Index(name="date_debut", columns={"date_debut"}), @ORM\Index(name="date_debut_bip", columns={"date_debut_bip"}), @ORM\Index(name="date_fin", columns={"date_fin"}), @ORM\Index(name="id_job", columns={"id_job"}), @ORM\Index(name="id_poste", columns={"id_poste"}), @ORM\Index(name="id_parent", columns={"id_parent"}), @ORM\Index(name="id_successeur", columns={"id_successeur"})})
 * @ORM\Entity
 */
class PTache
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=45, nullable=false)
     */
    private $type = 'TACHE';

    /**
     * @var string
     *
     * @ORM\Column(name="libelle", type="string", length=245, nullable=true)
     */
    private $libelle;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_debut", type="datetime", nullable=true)
     */
    private $dateDebut;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_debut_bip", type="datetime", nullable=true)
     */
    private $dateDebutBip;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_fin", type="datetime", nullable=true)
     */
    private $dateFin;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_fin_bip", type="datetime", nullable=true)
     */
    private $dateFinBip;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_reprise", type="datetime", nullable=true)
     */
    private $dateReprise;

    /**
     * @var string
     *
     * @ORM\Column(name="temps_passe", type="string", length=245, nullable=true)
     */
    private $tempsPasse;

    /**
     * @var string
     *
     * @ORM\Column(name="temps_prevu", type="string", length=245, nullable=true)
     */
    private $tempsPrevu;

    /**
     * @var string
     *
     * @ORM\Column(name="commentaire", type="string", length=245, nullable=true)
     */
    private $commentaire;

    /**
     * @var string
     *
     * @ORM\Column(name="etat", type="string", length=245, nullable=true)
     */
    private $etat;

    /**
     * @var boolean
     *
     * @ORM\Column(name="estimer", type="boolean", nullable=true)
     */
    private $estimer;

    /**
     * @var boolean
     *
     * @ORM\Column(name="verouiller", type="boolean", nullable=true)
     */
    private $verouiller;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordre_poste", type="integer", nullable=true)
     */
    private $ordrePoste;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isChanged", type="boolean", nullable=false)
     */
    private $ischanged = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="id_user", type="bigint", nullable=true)
     */
    private $idUser;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_job", referencedColumnName="idJob")
     * })
     */
    private $idJob;

    /**
     * @var \Admin\Entity\PTache
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PTache")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_parent", referencedColumnName="id")
     * })
     */
    private $idParent;

    /**
     * @var \Admin\Entity\PTache
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PTache")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_successeur", referencedColumnName="id")
     * })
     */
    private $idSuccesseur;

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
     * @return PTache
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
     * @return PTache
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
     * Set dateDebut
     *
     * @param \DateTime $dateDebut
     *
     * @return PTache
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
     * Set dateDebutBip
     *
     * @param \DateTime $dateDebutBip
     *
     * @return PTache
     */
    public function setDateDebutBip($dateDebutBip)
    {
        $this->dateDebutBip = $dateDebutBip;

        return $this;
    }

    /**
     * Get dateDebutBip
     *
     * @return \DateTime
     */
    public function getDateDebutBip()
    {
        return $this->dateDebutBip;
    }

    /**
     * Set dateFin
     *
     * @param \DateTime $dateFin
     *
     * @return PTache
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
     * Set dateFinBip
     *
     * @param \DateTime $dateFinBip
     *
     * @return PTache
     */
    public function setDateFinBip($dateFinBip)
    {
        $this->dateFinBip = $dateFinBip;

        return $this;
    }

    /**
     * Get dateFinBip
     *
     * @return \DateTime
     */
    public function getDateFinBip()
    {
        return $this->dateFinBip;
    }

    /**
     * Set dateReprise
     *
     * @param \DateTime $dateReprise
     *
     * @return PTache
     */
    public function setDateReprise($dateReprise)
    {
        $this->dateReprise = $dateReprise;

        return $this;
    }

    /**
     * Get dateReprise
     *
     * @return \DateTime
     */
    public function getDateReprise()
    {
        return $this->dateReprise;
    }

    /**
     * Set tempsPasse
     *
     * @param string $tempsPasse
     *
     * @return PTache
     */
    public function setTempsPasse($tempsPasse)
    {
        $this->tempsPasse = $tempsPasse;

        return $this;
    }

    /**
     * Get tempsPasse
     *
     * @return string
     */
    public function getTempsPasse()
    {
        return $this->tempsPasse;
    }

    /**
     * Set tempsPrevu
     *
     * @param string $tempsPrevu
     *
     * @return PTache
     */
    public function setTempsPrevu($tempsPrevu)
    {
        $this->tempsPrevu = $tempsPrevu;

        return $this;
    }

    /**
     * Get tempsPrevu
     *
     * @return string
     */
    public function getTempsPrevu()
    {
        return $this->tempsPrevu;
    }

    /**
     * Set commentaire
     *
     * @param string $commentaire
     *
     * @return PTache
     */
    public function setCommentaire($commentaire)
    {
        $this->commentaire = $commentaire;

        return $this;
    }

    /**
     * Get commentaire
     *
     * @return string
     */
    public function getCommentaire()
    {
        return $this->commentaire;
    }

    /**
     * Set etat
     *
     * @param string $etat
     *
     * @return PTache
     */
    public function setEtat($etat)
    {
        $this->etat = $etat;

        return $this;
    }

    /**
     * Get etat
     *
     * @return string
     */
    public function getEtat()
    {
        return $this->etat;
    }

    /**
     * Set estimer
     *
     * @param boolean $estimer
     *
     * @return PTache
     */
    public function setEstimer($estimer)
    {
        $this->estimer = $estimer;

        return $this;
    }

    /**
     * Get estimer
     *
     * @return boolean
     */
    public function getEstimer()
    {
        return $this->estimer;
    }

    /**
     * Set verouiller
     *
     * @param boolean $verouiller
     *
     * @return PTache
     */
    public function setVerouiller($verouiller)
    {
        $this->verouiller = $verouiller;

        return $this;
    }

    /**
     * Get verouiller
     *
     * @return boolean
     */
    public function getVerouiller()
    {
        return $this->verouiller;
    }

    /**
     * Set ordrePoste
     *
     * @param integer $ordrePoste
     *
     * @return PTache
     */
    public function setOrdrePoste($ordrePoste)
    {
        $this->ordrePoste = $ordrePoste;

        return $this;
    }

    /**
     * Get ordrePoste
     *
     * @return integer
     */
    public function getOrdrePoste()
    {
        return $this->ordrePoste;
    }

    /**
     * Set ischanged
     *
     * @param boolean $ischanged
     *
     * @return PTache
     */
    public function setIschanged($ischanged)
    {
        $this->ischanged = $ischanged;

        return $this;
    }

    /**
     * Get ischanged
     *
     * @return boolean
     */
    public function getIschanged()
    {
        return $this->ischanged;
    }

    /**
     * Set idUser
     *
     * @param integer $idUser
     *
     * @return PTache
     */
    public function setIdUser($idUser)
    {
        $this->idUser = $idUser;

        return $this;
    }

    /**
     * Get idUser
     *
     * @return integer
     */
    public function getIdUser()
    {
        return $this->idUser;
    }

    /**
     * Set idJob
     *
     * @param \Admin\Entity\Job $idJob
     *
     * @return PTache
     */
    public function setIdJob(\Admin\Entity\Job $idJob = null)
    {
        $this->idJob = $idJob;

        return $this;
    }

    /**
     * Get idJob
     *
     * @return \Admin\Entity\Job
     */
    public function getIdJob()
    {
        return $this->idJob;
    }

    /**
     * Set idParent
     *
     * @param \Admin\Entity\PTache $idParent
     *
     * @return PTache
     */
    public function setIdParent(\Admin\Entity\PTache $idParent = null)
    {
        $this->idParent = $idParent;

        return $this;
    }

    /**
     * Get idParent
     *
     * @return \Admin\Entity\PTache
     */
    public function getIdParent()
    {
        return $this->idParent;
    }

    /**
     * Set idSuccesseur
     *
     * @param \Admin\Entity\PTache $idSuccesseur
     *
     * @return PTache
     */
    public function setIdSuccesseur(\Admin\Entity\PTache $idSuccesseur = null)
    {
        $this->idSuccesseur = $idSuccesseur;

        return $this;
    }

    /**
     * Get idSuccesseur
     *
     * @return \Admin\Entity\PTache
     */
    public function getIdSuccesseur()
    {
        return $this->idSuccesseur;
    }

    /**
     * Set idPoste
     *
     * @param \Admin\Entity\SpPoste $idPoste
     *
     * @return PTache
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
}
