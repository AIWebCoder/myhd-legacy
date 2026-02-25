<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfExportDocument
 *
 * @ORM\Table(name="pf_export_document")
 * @ORM\Entity
 */
class PfExportDocument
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
     * @ORM\Column(name="nom_document", type="string", length=255, nullable=true)
     */
    private $nomDocument;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_integration", type="datetime", nullable=true)
     */
    private $dateIntegration;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_relance", type="datetime", nullable=true)
     */
    private $dateRelance;

    /**
     * @var string
     *
     * @ORM\Column(name="etat", type="string", length=255, nullable=true)
     */
    private $etat;

    /**
     * @var string
     *
     * @ORM\Column(name="profile", type="string", length=255, nullable=true)
     */
    private $profile;

    /**
     * @var string
     *
     * @ORM\Column(name="nbr_job", type="string", length=255, nullable=true)
     */
    private $nbrJob;

    /**
     * @var boolean
     *
     * @ORM\Column(name="relance_mail", type="boolean", nullable=false)
     */
    private $relanceMail = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="relance_impression", type="boolean", nullable=false)
     */
    private $relanceImpression = '0';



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
     * Set nomDocument
     *
     * @param string $nomDocument
     *
     * @return PfExportDocument
     */
    public function setNomDocument($nomDocument)
    {
        $this->nomDocument = $nomDocument;

        return $this;
    }

    /**
     * Get nomDocument
     *
     * @return string
     */
    public function getNomDocument()
    {
        return $this->nomDocument;
    }

    /**
     * Set dateIntegration
     *
     * @param \DateTime $dateIntegration
     *
     * @return PfExportDocument
     */
    public function setDateIntegration($dateIntegration)
    {
        $this->dateIntegration = $dateIntegration;

        return $this;
    }

    /**
     * Get dateIntegration
     *
     * @return \DateTime
     */
    public function getDateIntegration()
    {
        return $this->dateIntegration;
    }

    /**
     * Set dateRelance
     *
     * @param \DateTime $dateRelance
     *
     * @return PfExportDocument
     */
    public function setDateRelance($dateRelance)
    {
        $this->dateRelance = $dateRelance;

        return $this;
    }

    /**
     * Get dateRelance
     *
     * @return \DateTime
     */
    public function getDateRelance()
    {
        return $this->dateRelance;
    }

    /**
     * Set etat
     *
     * @param string $etat
     *
     * @return PfExportDocument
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
     * Set profile
     *
     * @param string $profile
     *
     * @return PfExportDocument
     */
    public function setProfile($profile)
    {
        $this->profile = $profile;

        return $this;
    }

    /**
     * Get profile
     *
     * @return string
     */
    public function getProfile()
    {
        return $this->profile;
    }

    /**
     * Set nbrJob
     *
     * @param string $nbrJob
     *
     * @return PfExportDocument
     */
    public function setNbrJob($nbrJob)
    {
        $this->nbrJob = $nbrJob;

        return $this;
    }

    /**
     * Get nbrJob
     *
     * @return string
     */
    public function getNbrJob()
    {
        return $this->nbrJob;
    }

    /**
     * Set relanceMail
     *
     * @param boolean $relanceMail
     *
     * @return PfExportDocument
     */
    public function setRelanceMail($relanceMail)
    {
        $this->relanceMail = $relanceMail;

        return $this;
    }

    /**
     * Get relanceMail
     *
     * @return boolean
     */
    public function getRelanceMail()
    {
        return $this->relanceMail;
    }

    /**
     * Set relanceImpression
     *
     * @param boolean $relanceImpression
     *
     * @return PfExportDocument
     */
    public function setRelanceImpression($relanceImpression)
    {
        $this->relanceImpression = $relanceImpression;

        return $this;
    }

    /**
     * Get relanceImpression
     *
     * @return boolean
     */
    public function getRelanceImpression()
    {
        return $this->relanceImpression;
    }
}
