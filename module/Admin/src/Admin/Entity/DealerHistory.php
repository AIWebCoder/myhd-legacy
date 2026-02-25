<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DealerHistory
 *
 * @ORM\Table(name="dealer_history")
 * @ORM\Entity
 */
class DealerHistory
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idDealerHistory", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $iddealerhistory;

    /**
     * @var string
     *
     * @ORM\Column(name="dealerCustomerGender", type="string", length=45, nullable=true)
     */
    private $dealercustomergender;

    /**
     * @var string
     *
     * @ORM\Column(name="dealerCustomerFirstname", type="string", length=255, nullable=true)
     */
    private $dealercustomerfirstname;

    /**
     * @var string
     *
     * @ORM\Column(name="dealerCustomerLastname", type="string", length=255, nullable=true)
     */
    private $dealercustomerlastname;

    /**
     * @var string
     *
     * @ORM\Column(name="dealerCustomerMail", type="string", length=255, nullable=true)
     */
    private $dealercustomermail;

    /**
     * @var string
     *
     * @ORM\Column(name="dealerCustomerDateSendingMail", type="string", length=255, nullable=true)
     */
    private $dealercustomerdatesendingmail;

    /**
     * @var string
     *
     * @ORM\Column(name="IntraprintJobnumber", type="string", length=45, nullable=true)
     */
    private $intraprintjobnumber;

    /**
     * @var string
     *
     * @ORM\Column(name="dealerJobnumber", type="string", length=45, nullable=true)
     */
    private $dealerjobnumber;

    /**
     * @var string
     *
     * @ORM\Column(name="intraprintCodeDealer", type="string", length=45, nullable=true)
     */
    private $intraprintcodedealer;

    /**
     * @var string
     *
     * @ORM\Column(name="nameDealer", type="string", length=255, nullable=true)
     */
    private $namedealer;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkUser", type="bigint", nullable=true)
     */
    private $idfkuser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkJob", type="bigint", nullable=true)
     */
    private $idfkjob;

    /**
     * @var string
     *
     * @ORM\Column(name="tokenIdHistory", type="string", length=255, nullable=true)
     */
    private $tokenidhistory;



    /**
     * Get iddealerhistory
     *
     * @return integer
     */
    public function getIddealerhistory()
    {
        return $this->iddealerhistory;
    }

    /**
     * Set dealercustomergender
     *
     * @param string $dealercustomergender
     *
     * @return DealerHistory
     */
    public function setDealercustomergender($dealercustomergender)
    {
        $this->dealercustomergender = $dealercustomergender;

        return $this;
    }

    /**
     * Get dealercustomergender
     *
     * @return string
     */
    public function getDealercustomergender()
    {
        return $this->dealercustomergender;
    }

    /**
     * Set dealercustomerfirstname
     *
     * @param string $dealercustomerfirstname
     *
     * @return DealerHistory
     */
    public function setDealercustomerfirstname($dealercustomerfirstname)
    {
        $this->dealercustomerfirstname = $dealercustomerfirstname;

        return $this;
    }

    /**
     * Get dealercustomerfirstname
     *
     * @return string
     */
    public function getDealercustomerfirstname()
    {
        return $this->dealercustomerfirstname;
    }

    /**
     * Set dealercustomerlastname
     *
     * @param string $dealercustomerlastname
     *
     * @return DealerHistory
     */
    public function setDealercustomerlastname($dealercustomerlastname)
    {
        $this->dealercustomerlastname = $dealercustomerlastname;

        return $this;
    }

    /**
     * Get dealercustomerlastname
     *
     * @return string
     */
    public function getDealercustomerlastname()
    {
        return $this->dealercustomerlastname;
    }

    /**
     * Set dealercustomermail
     *
     * @param string $dealercustomermail
     *
     * @return DealerHistory
     */
    public function setDealercustomermail($dealercustomermail)
    {
        $this->dealercustomermail = $dealercustomermail;

        return $this;
    }

    /**
     * Get dealercustomermail
     *
     * @return string
     */
    public function getDealercustomermail()
    {
        return $this->dealercustomermail;
    }

    /**
     * Set dealercustomerdatesendingmail
     *
     * @param string $dealercustomerdatesendingmail
     *
     * @return DealerHistory
     */
    public function setDealercustomerdatesendingmail($dealercustomerdatesendingmail)
    {
        $this->dealercustomerdatesendingmail = $dealercustomerdatesendingmail;

        return $this;
    }

    /**
     * Get dealercustomerdatesendingmail
     *
     * @return string
     */
    public function getDealercustomerdatesendingmail()
    {
        return $this->dealercustomerdatesendingmail;
    }

    /**
     * Set intraprintjobnumber
     *
     * @param string $intraprintjobnumber
     *
     * @return DealerHistory
     */
    public function setIntraprintjobnumber($intraprintjobnumber)
    {
        $this->intraprintjobnumber = $intraprintjobnumber;

        return $this;
    }

    /**
     * Get intraprintjobnumber
     *
     * @return string
     */
    public function getIntraprintjobnumber()
    {
        return $this->intraprintjobnumber;
    }

    /**
     * Set dealerjobnumber
     *
     * @param string $dealerjobnumber
     *
     * @return DealerHistory
     */
    public function setDealerjobnumber($dealerjobnumber)
    {
        $this->dealerjobnumber = $dealerjobnumber;

        return $this;
    }

    /**
     * Get dealerjobnumber
     *
     * @return string
     */
    public function getDealerjobnumber()
    {
        return $this->dealerjobnumber;
    }

    /**
     * Set intraprintcodedealer
     *
     * @param string $intraprintcodedealer
     *
     * @return DealerHistory
     */
    public function setIntraprintcodedealer($intraprintcodedealer)
    {
        $this->intraprintcodedealer = $intraprintcodedealer;

        return $this;
    }

    /**
     * Get intraprintcodedealer
     *
     * @return string
     */
    public function getIntraprintcodedealer()
    {
        return $this->intraprintcodedealer;
    }

    /**
     * Set namedealer
     *
     * @param string $namedealer
     *
     * @return DealerHistory
     */
    public function setNamedealer($namedealer)
    {
        $this->namedealer = $namedealer;

        return $this;
    }

    /**
     * Get namedealer
     *
     * @return string
     */
    public function getNamedealer()
    {
        return $this->namedealer;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return DealerHistory
     */
    public function setIdfkuser($idfkuser)
    {
        $this->idfkuser = $idfkuser;

        return $this;
    }

    /**
     * Get idfkuser
     *
     * @return integer
     */
    public function getIdfkuser()
    {
        return $this->idfkuser;
    }

    /**
     * Set idfkjob
     *
     * @param integer $idfkjob
     *
     * @return DealerHistory
     */
    public function setIdfkjob($idfkjob)
    {
        $this->idfkjob = $idfkjob;

        return $this;
    }

    /**
     * Get idfkjob
     *
     * @return integer
     */
    public function getIdfkjob()
    {
        return $this->idfkjob;
    }

    /**
     * Set tokenidhistory
     *
     * @param string $tokenidhistory
     *
     * @return DealerHistory
     */
    public function setTokenidhistory($tokenidhistory)
    {
        $this->tokenidhistory = $tokenidhistory;

        return $this;
    }

    /**
     * Get tokenidhistory
     *
     * @return string
     */
    public function getTokenidhistory()
    {
        return $this->tokenidhistory;
    }
}
