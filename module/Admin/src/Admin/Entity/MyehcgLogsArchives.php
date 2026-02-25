<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * MyehcgLogsArchives
 *
 * @ORM\Table(name="myehcg_logs_archives")
 * @ORM\Entity
 */
class MyehcgLogsArchives
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idLog", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idlog;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateLog", type="datetime", nullable=true)
     */
    private $datelog;

    /**
     * @var string
     *
     * @ORM\Column(name="jobNumberLog", type="string", length=45, nullable=true)
     */
    private $jobnumberlog;

    /**
     * @var string
     *
     * @ORM\Column(name="jobTitleLog", type="text", length=65535, nullable=true)
     */
    private $jobtitlelog;

    /**
     * @var string
     *
     * @ORM\Column(name="fileBatNameLog", type="string", length=255, nullable=true)
     */
    private $filebatnamelog;

    /**
     * @var string
     *
     * @ORM\Column(name="customerCodeLog", type="string", length=45, nullable=true)
     */
    private $customercodelog;

    /**
     * @var string
     *
     * @ORM\Column(name="customerNameLog", type="string", length=255, nullable=true)
     */
    private $customernamelog;

    /**
     * @var string
     *
     * @ORM\Column(name="loginUserLog", type="string", length=45, nullable=true)
     */
    private $loginuserlog;

    /**
     * @var string
     *
     * @ORM\Column(name="sourceLog", type="string", length=45, nullable=true)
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
     * Get idlog
     *
     * @return integer
     */
    public function getIdlog()
    {
        return $this->idlog;
    }

    /**
     * Set datelog
     *
     * @param \DateTime $datelog
     *
     * @return MyehcgLogsArchives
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
     * Set jobnumberlog
     *
     * @param string $jobnumberlog
     *
     * @return MyehcgLogsArchives
     */
    public function setJobnumberlog($jobnumberlog)
    {
        $this->jobnumberlog = $jobnumberlog;

        return $this;
    }

    /**
     * Get jobnumberlog
     *
     * @return string
     */
    public function getJobnumberlog()
    {
        return $this->jobnumberlog;
    }

    /**
     * Set jobtitlelog
     *
     * @param string $jobtitlelog
     *
     * @return MyehcgLogsArchives
     */
    public function setJobtitlelog($jobtitlelog)
    {
        $this->jobtitlelog = $jobtitlelog;

        return $this;
    }

    /**
     * Get jobtitlelog
     *
     * @return string
     */
    public function getJobtitlelog()
    {
        return $this->jobtitlelog;
    }

    /**
     * Set filebatnamelog
     *
     * @param string $filebatnamelog
     *
     * @return MyehcgLogsArchives
     */
    public function setFilebatnamelog($filebatnamelog)
    {
        $this->filebatnamelog = $filebatnamelog;

        return $this;
    }

    /**
     * Get filebatnamelog
     *
     * @return string
     */
    public function getFilebatnamelog()
    {
        return $this->filebatnamelog;
    }

    /**
     * Set customercodelog
     *
     * @param string $customercodelog
     *
     * @return MyehcgLogsArchives
     */
    public function setCustomercodelog($customercodelog)
    {
        $this->customercodelog = $customercodelog;

        return $this;
    }

    /**
     * Get customercodelog
     *
     * @return string
     */
    public function getCustomercodelog()
    {
        return $this->customercodelog;
    }

    /**
     * Set customernamelog
     *
     * @param string $customernamelog
     *
     * @return MyehcgLogsArchives
     */
    public function setCustomernamelog($customernamelog)
    {
        $this->customernamelog = $customernamelog;

        return $this;
    }

    /**
     * Get customernamelog
     *
     * @return string
     */
    public function getCustomernamelog()
    {
        return $this->customernamelog;
    }

    /**
     * Set loginuserlog
     *
     * @param string $loginuserlog
     *
     * @return MyehcgLogsArchives
     */
    public function setLoginuserlog($loginuserlog)
    {
        $this->loginuserlog = $loginuserlog;

        return $this;
    }

    /**
     * Get loginuserlog
     *
     * @return string
     */
    public function getLoginuserlog()
    {
        return $this->loginuserlog;
    }

    /**
     * Set sourcelog
     *
     * @param string $sourcelog
     *
     * @return MyehcgLogsArchives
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
     * @return MyehcgLogsArchives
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
     * @return MyehcgLogsArchives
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
}
