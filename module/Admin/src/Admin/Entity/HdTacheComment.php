<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTacheComment
 *
 * @ORM\Table(name="hd_tache_comment", indexes={@ORM\Index(name="id_job", columns={"id_job"}), @ORM\Index(name="id_devis", columns={"id_devis"}), @ORM\Index(name="id_user", columns={"id_user"}), @ORM\Index(name="id_tache", columns={"id_tache"}), @ORM\Index(name="id_contact", columns={"id_contact"}), @ORM\Index(name="id_customer", columns={"id_customer"})})
 * @ORM\Entity
 */
class HdTacheComment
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
     * @ORM\Column(name="commentaire", type="string", length=255, nullable=false)
     */
    private $commentaire;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_comment", type="datetime", nullable=false)
     */
    private $dateComment;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_active", type="boolean", nullable=false)
     */
    private $isActive = '1';

    /**
     * @var string
     *
     * @ORM\Column(name="name_user", type="string", length=55, nullable=true)
     */
    private $nameUser;

    /**
     * @var \Admin\Entity\Customer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Customer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_customer", referencedColumnName="idCustomer")
     * })
     */
    private $idCustomer;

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
     * @var \Admin\Entity\HdTache
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdTache")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tache", referencedColumnName="id")
     * })
     */
    private $idTache;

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
     * @var \Admin\Entity\HdQuote
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdQuote")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_devis", referencedColumnName="id")
     * })
     */
    private $idDevis;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set commentaire
     *
     * @param string $commentaire
     *
     * @return HdTacheComment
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
     * Set dateComment
     *
     * @param \DateTime $dateComment
     *
     * @return HdTacheComment
     */
    public function setDateComment($dateComment)
    {
        $this->dateComment = $dateComment;

        return $this;
    }

    /**
     * Get dateComment
     *
     * @return \DateTime
     */
    public function getDateComment()
    {
        return $this->dateComment;
    }

    /**
     * Set isActive
     *
     * @param boolean $isActive
     *
     * @return HdTacheComment
     */
    public function setIsActive($isActive)
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * Get isActive
     *
     * @return boolean
     */
    public function getIsActive()
    {
        return $this->isActive;
    }

    /**
     * Set nameUser
     *
     * @param string $nameUser
     *
     * @return HdTacheComment
     */
    public function setNameUser($nameUser)
    {
        $this->nameUser = $nameUser;

        return $this;
    }

    /**
     * Get nameUser
     *
     * @return string
     */
    public function getNameUser()
    {
        return $this->nameUser;
    }

    /**
     * Set idCustomer
     *
     * @param \Admin\Entity\Customer $idCustomer
     *
     * @return HdTacheComment
     */
    public function setIdCustomer(\Admin\Entity\Customer $idCustomer = null)
    {
        $this->idCustomer = $idCustomer;

        return $this;
    }

    /**
     * Get idCustomer
     *
     * @return \Admin\Entity\Customer
     */
    public function getIdCustomer()
    {
        return $this->idCustomer;
    }

    /**
     * Set idContact
     *
     * @param \Admin\Entity\Contact $idContact
     *
     * @return HdTacheComment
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

    /**
     * Set idTache
     *
     * @param \Admin\Entity\HdTache $idTache
     *
     * @return HdTacheComment
     */
    public function setIdTache(\Admin\Entity\HdTache $idTache = null)
    {
        $this->idTache = $idTache;

        return $this;
    }

    /**
     * Get idTache
     *
     * @return \Admin\Entity\HdTache
     */
    public function getIdTache()
    {
        return $this->idTache;
    }

    /**
     * Set idUser
     *
     * @param \Admin\Entity\User $idUser
     *
     * @return HdTacheComment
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

    /**
     * Set idDevis
     *
     * @param \Admin\Entity\HdQuote $idDevis
     *
     * @return HdTacheComment
     */
    public function setIdDevis(\Admin\Entity\HdQuote $idDevis = null)
    {
        $this->idDevis = $idDevis;

        return $this;
    }

    /**
     * Get idDevis
     *
     * @return \Admin\Entity\HdQuote
     */
    public function getIdDevis()
    {
        return $this->idDevis;
    }

    /**
     * Set idJob
     *
     * @param \Admin\Entity\Job $idJob
     *
     * @return HdTacheComment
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
}
