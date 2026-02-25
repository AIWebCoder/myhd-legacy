<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * JobInvoicingComment
 *
 * @ORM\Table(name="job_invoicing_comment", indexes={@ORM\Index(name="idJob", columns={"idJob"}), @ORM\Index(name="idUser", columns={"idUser"})})
 * @ORM\Entity
 */
class JobInvoicingComment
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idJobInvoicingComment", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idjobinvoicingcomment;

    /**
     * @var string
     *
     * @ORM\Column(name="contentComment", type="text", length=65535, nullable=false)
     */
    private $contentcomment;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateComment", type="datetime", nullable=false)
     */
    private $datecomment;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idJob", referencedColumnName="idJob")
     * })
     */
    private $idjob;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idUser", referencedColumnName="idUser")
     * })
     */
    private $iduser;



    /**
     * Get idjobinvoicingcomment
     *
     * @return integer
     */
    public function getIdjobinvoicingcomment()
    {
        return $this->idjobinvoicingcomment;
    }

    /**
     * Set contentcomment
     *
     * @param string $contentcomment
     *
     * @return JobInvoicingComment
     */
    public function setContentcomment($contentcomment)
    {
        $this->contentcomment = $contentcomment;

        return $this;
    }

    /**
     * Get contentcomment
     *
     * @return string
     */
    public function getContentcomment()
    {
        return $this->contentcomment;
    }

    /**
     * Set datecomment
     *
     * @param \DateTime $datecomment
     *
     * @return JobInvoicingComment
     */
    public function setDatecomment($datecomment)
    {
        $this->datecomment = $datecomment;

        return $this;
    }

    /**
     * Get datecomment
     *
     * @return \DateTime
     */
    public function getDatecomment()
    {
        return $this->datecomment;
    }

    /**
     * Set idjob
     *
     * @param \Admin\Entity\Job $idjob
     *
     * @return JobInvoicingComment
     */
    public function setIdjob(\Admin\Entity\Job $idjob = null)
    {
        $this->idjob = $idjob;

        return $this;
    }

    /**
     * Get idjob
     *
     * @return \Admin\Entity\Job
     */
    public function getIdjob()
    {
        return $this->idjob;
    }

    /**
     * Set iduser
     *
     * @param \Admin\Entity\User $iduser
     *
     * @return JobInvoicingComment
     */
    public function setIduser(\Admin\Entity\User $iduser = null)
    {
        $this->iduser = $iduser;

        return $this;
    }

    /**
     * Get iduser
     *
     * @return \Admin\Entity\User
     */
    public function getIduser()
    {
        return $this->iduser;
    }
}
