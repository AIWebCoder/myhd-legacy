<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdMarketing
 *
 * @ORM\Table(name="hd_marketing")
 * @ORM\Entity
 */
class HdMarketing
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
     * @ORM\Column(name="campagne", type="string", length=255, nullable=false)
     */
    private $campagne;

    /**
     * @var string
     *
     * @ORM\Column(name="statut", type="string", length=55, nullable=false)
     */
    private $statut;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=55, nullable=false)
     */
    private $type;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_planification", type="datetime", nullable=true)
     */
    private $datePlanification;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_creation", type="datetime", nullable=false)
     */
    private $dateCreation;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_lancement", type="datetime", nullable=true)
     */
    private $dateLancement;

    /**
     * @var string
     *
     * @ORM\Column(name="subject_email", type="string", length=255, nullable=true)
     */
    private $subjectEmail;

    /**
     * @var string
     *
     * @ORM\Column(name="source_email", type="string", length=55, nullable=true)
     */
    private $sourceEmail;

    /**
     * @var string
     *
     * @ORM\Column(name="content_email", type="text", length=65535, nullable=true)
     */
    private $contentEmail;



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
     * Set campagne
     *
     * @param string $campagne
     *
     * @return HdMarketing
     */
    public function setCampagne($campagne)
    {
        $this->campagne = $campagne;

        return $this;
    }

    /**
     * Get campagne
     *
     * @return string
     */
    public function getCampagne()
    {
        return $this->campagne;
    }

    /**
     * Set statut
     *
     * @param string $statut
     *
     * @return HdMarketing
     */
    public function setStatut($statut)
    {
        $this->statut = $statut;

        return $this;
    }

    /**
     * Get statut
     *
     * @return string
     */
    public function getStatut()
    {
        return $this->statut;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return HdMarketing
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
     * Set datePlanification
     *
     * @param \DateTime $datePlanification
     *
     * @return HdMarketing
     */
    public function setDatePlanification($datePlanification)
    {
        $this->datePlanification = $datePlanification;

        return $this;
    }

    /**
     * Get datePlanification
     *
     * @return \DateTime
     */
    public function getDatePlanification()
    {
        return $this->datePlanification;
    }

    /**
     * Set dateCreation
     *
     * @param \DateTime $dateCreation
     *
     * @return HdMarketing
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
     * Set dateLancement
     *
     * @param \DateTime $dateLancement
     *
     * @return HdMarketing
     */
    public function setDateLancement($dateLancement)
    {
        $this->dateLancement = $dateLancement;

        return $this;
    }

    /**
     * Get dateLancement
     *
     * @return \DateTime
     */
    public function getDateLancement()
    {
        return $this->dateLancement;
    }

    /**
     * Set subjectEmail
     *
     * @param string $subjectEmail
     *
     * @return HdMarketing
     */
    public function setSubjectEmail($subjectEmail)
    {
        $this->subjectEmail = $subjectEmail;

        return $this;
    }

    /**
     * Get subjectEmail
     *
     * @return string
     */
    public function getSubjectEmail()
    {
        return $this->subjectEmail;
    }

    /**
     * Set sourceEmail
     *
     * @param string $sourceEmail
     *
     * @return HdMarketing
     */
    public function setSourceEmail($sourceEmail)
    {
        $this->sourceEmail = $sourceEmail;

        return $this;
    }

    /**
     * Get sourceEmail
     *
     * @return string
     */
    public function getSourceEmail()
    {
        return $this->sourceEmail;
    }

    /**
     * Set contentEmail
     *
     * @param string $contentEmail
     *
     * @return HdMarketing
     */
    public function setContentEmail($contentEmail)
    {
        $this->contentEmail = $contentEmail;

        return $this;
    }

    /**
     * Get contentEmail
     *
     * @return string
     */
    public function getContentEmail()
    {
        return $this->contentEmail;
    }
}
