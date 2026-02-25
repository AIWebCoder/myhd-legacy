<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Jobbat
 *
 * @ORM\Table(name="jobbat", indexes={@ORM\Index(name="idJob", columns={"idJob", "idMedia"}), @ORM\Index(name="idMedia", columns={"idMedia"}), @ORM\Index(name="IDX_F23DA206DA90FD7F", columns={"idJob"})})
 * @ORM\Entity
 */
class Jobbat
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idJobBat", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idjobbat;

    /**
     * @var integer
     *
     * @ORM\Column(name="versionbat", type="integer", nullable=true)
     */
    private $versionbat;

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
     * @var \Admin\Entity\Media
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Media")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idMedia", referencedColumnName="id")
     * })
     */
    private $idmedia;



    /**
     * Get idjobbat
     *
     * @return integer
     */
    public function getIdjobbat()
    {
        return $this->idjobbat;
    }

    /**
     * Set versionbat
     *
     * @param integer $versionbat
     *
     * @return Jobbat
     */
    public function setVersionbat($versionbat)
    {
        $this->versionbat = $versionbat;

        return $this;
    }

    /**
     * Get versionbat
     *
     * @return integer
     */
    public function getVersionbat()
    {
        return $this->versionbat;
    }

    /**
     * Set idjob
     *
     * @param \Admin\Entity\Job $idjob
     *
     * @return Jobbat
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
     * Set idmedia
     *
     * @param \Admin\Entity\Media $idmedia
     *
     * @return Jobbat
     */
    public function setIdmedia(\Admin\Entity\Media $idmedia = null)
    {
        $this->idmedia = $idmedia;

        return $this;
    }

    /**
     * Get idmedia
     *
     * @return \Admin\Entity\Media
     */
    public function getIdmedia()
    {
        return $this->idmedia;
    }
}
