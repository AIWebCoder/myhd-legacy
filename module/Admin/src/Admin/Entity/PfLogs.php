<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfLogs
 *
 * @ORM\Table(name="pf_logs")
 * @ORM\Entity
 */
class PfLogs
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
     * @ORM\Column(name="dateLog", type="datetime", nullable=true)
     */
    private $datelog;

    /**
     * @var string
     *
     * @ORM\Column(name="jobnumber", type="string", length=255, nullable=true)
     */
    private $jobnumber;

    /**
     * @var string
     *
     * @ORM\Column(name="TitleLog", type="text", length=65535, nullable=true)
     */
    private $titlelog;

    /**
     * @var string
     *
     * @ORM\Column(name="sourceLog", type="string", length=255, nullable=true)
     */
    private $sourcelog;

    /**
     * @var string
     *
     * @ORM\Column(name="messageLog", type="text", length=65535, nullable=true)
     */
    private $messagelog;

    /**
     * @var boolean
     *
     * @ORM\Column(name="statusLog", type="boolean", nullable=true)
     */
    private $statuslog;

    /**
     * @var string
     *
     * @ORM\Column(name="clientLog", type="string", length=255, nullable=true)
     */
    private $clientlog;

    /**
     * @var integer
     *
     * @ORM\Column(name="exportid", type="integer", nullable=true)
     */
    private $exportid;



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
     * Set datelog
     *
     * @param \DateTime $datelog
     *
     * @return PfLogs
     */
    public function setDatelog($datelog)
    {
        $this->datelog = $datelog;

        return $this;
    }

    /**
     * Get datelog
     *
     * @return \DateTime
     */
    public function getDatelog()
    {
        return $this->datelog;
    }

    /**
     * Set jobnumber
     *
     * @param string $jobnumber
     *
     * @return PfLogs
     */
    public function setJobnumber($jobnumber)
    {
        $this->jobnumber = $jobnumber;

        return $this;
    }

    /**
     * Get jobnumber
     *
     * @return string
     */
    public function getJobnumber()
    {
        return $this->jobnumber;
    }

    /**
     * Set titlelog
     *
     * @param string $titlelog
     *
     * @return PfLogs
     */
    public function setTitlelog($titlelog)
    {
        $this->titlelog = $titlelog;

        return $this;
    }

    /**
     * Get titlelog
     *
     * @return string
     */
    public function getTitlelog()
    {
        return $this->titlelog;
    }

    /**
     * Set sourcelog
     *
     * @param string $sourcelog
     *
     * @return PfLogs
     */
    public function setSourcelog($sourcelog)
    {
        $this->sourcelog = $sourcelog;

        return $this;
    }

    /**
     * Get sourcelog
     *
     * @return string
     */
    public function getSourcelog()
    {
        return $this->sourcelog;
    }

    /**
     * Set messagelog
     *
     * @param string $messagelog
     *
     * @return PfLogs
     */
    public function setMessagelog($messagelog)
    {
        $this->messagelog = $messagelog;

        return $this;
    }

    /**
     * Get messagelog
     *
     * @return string
     */
    public function getMessagelog()
    {
        return $this->messagelog;
    }

    /**
     * Set statuslog
     *
     * @param boolean $statuslog
     *
     * @return PfLogs
     */
    public function setStatuslog($statuslog)
    {
        $this->statuslog = $statuslog;

        return $this;
    }

    /**
     * Get statuslog
     *
     * @return boolean
     */
    public function getStatuslog()
    {
        return $this->statuslog;
    }

    /**
     * Set clientlog
     *
     * @param string $clientlog
     *
     * @return PfLogs
     */
    public function setClientlog($clientlog)
    {
        $this->clientlog = $clientlog;

        return $this;
    }

    /**
     * Get clientlog
     *
     * @return string
     */
    public function getClientlog()
    {
        return $this->clientlog;
    }

    /**
     * Set exportid
     *
     * @param integer $exportid
     *
     * @return PfLogs
     */
    public function setExportid($exportid)
    {
        $this->exportid = $exportid;

        return $this;
    }

    /**
     * Get exportid
     *
     * @return integer
     */
    public function getExportid()
    {
        return $this->exportid;
    }
}
