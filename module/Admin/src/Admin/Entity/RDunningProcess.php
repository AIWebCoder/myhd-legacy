<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RDunningProcess
 *
 * @ORM\Table(name="r_dunning_process", indexes={@ORM\Index(name="fk_r_dunning_process_r_customer_response1_idx", columns={"idfk_response"}), @ORM\Index(name="fk_r_dunning_process_r_courier1_idx", columns={"idfk_courier"})})
 * @ORM\Entity
 */
class RDunningProcess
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
     * @var \DateTime
     *
     * @ORM\Column(name="date", type="date", nullable=true)
     */
    private $date;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="run_date", type="date", nullable=true)
     */
    private $runDate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="promise_date", type="date", nullable=true)
     */
    private $promiseDate;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=45, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="comment", type="text", length=65535, nullable=true)
     */
    private $comment;

    /**
     * @var string
     *
     * @ORM\Column(name="num_recommended", type="string", length=255, nullable=true)
     */
    private $numRecommended;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_printed", type="boolean", nullable=true)
     */
    private $isPrinted = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idfk_user", type="bigint", nullable=true)
     */
    private $idfkUser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfk_customer", type="bigint", nullable=true)
     */
    private $idfkCustomer;

    /**
     * @var \Admin\Entity\RMail
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RMail")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_courier", referencedColumnName="id_courier")
     * })
     */
    private $idfkCourier;

    /**
     * @var \Admin\Entity\RCustomerResponse
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RCustomerResponse")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_response", referencedColumnName="id_cr")
     * })
     */
    private $idfkResponse;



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
     * Set date
     *
     * @param \DateTime $date
     *
     * @return RDunningProcess
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * Get date
     *
     * @return \DateTime
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Set runDate
     *
     * @param \DateTime $runDate
     *
     * @return RDunningProcess
     */
    public function setRunDate($runDate)
    {
        $this->runDate = $runDate;

        return $this;
    }

    /**
     * Get runDate
     *
     * @return \DateTime
     */
    public function getRunDate()
    {
        return $this->runDate;
    }

    /**
     * Set promiseDate
     *
     * @param \DateTime $promiseDate
     *
     * @return RDunningProcess
     */
    public function setPromiseDate($promiseDate)
    {
        $this->promiseDate = $promiseDate;

        return $this;
    }

    /**
     * Get promiseDate
     *
     * @return \DateTime
     */
    public function getPromiseDate()
    {
        return $this->promiseDate;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return RDunningProcess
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
     * Set comment
     *
     * @param string $comment
     *
     * @return RDunningProcess
     */
    public function setComment($comment)
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * Get comment
     *
     * @return string
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * Set numRecommended
     *
     * @param string $numRecommended
     *
     * @return RDunningProcess
     */
    public function setNumRecommended($numRecommended)
    {
        $this->numRecommended = $numRecommended;

        return $this;
    }

    /**
     * Get numRecommended
     *
     * @return string
     */
    public function getNumRecommended()
    {
        return $this->numRecommended;
    }

    /**
     * Set isPrinted
     *
     * @param boolean $isPrinted
     *
     * @return RDunningProcess
     */
    public function setIsPrinted($isPrinted)
    {
        $this->isPrinted = $isPrinted;

        return $this;
    }

    /**
     * Get isPrinted
     *
     * @return boolean
     */
    public function getIsPrinted()
    {
        return $this->isPrinted;
    }

    /**
     * Set idfkUser
     *
     * @param integer $idfkUser
     *
     * @return RDunningProcess
     */
    public function setIdfkUser($idfkUser)
    {
        $this->idfkUser = $idfkUser;

        return $this;
    }

    /**
     * Get idfkUser
     *
     * @return integer
     */
    public function getIdfkUser()
    {
        return $this->idfkUser;
    }

    /**
     * Set idfkCustomer
     *
     * @param integer $idfkCustomer
     *
     * @return RDunningProcess
     */
    public function setIdfkCustomer($idfkCustomer)
    {
        $this->idfkCustomer = $idfkCustomer;

        return $this;
    }

    /**
     * Get idfkCustomer
     *
     * @return integer
     */
    public function getIdfkCustomer()
    {
        return $this->idfkCustomer;
    }

    /**
     * Set idfkCourier
     *
     * @param \Admin\Entity\RMail $idfkCourier
     *
     * @return RDunningProcess
     */
    public function setIdfkCourier(\Admin\Entity\RMail $idfkCourier = null)
    {
        $this->idfkCourier = $idfkCourier;

        return $this;
    }

    /**
     * Get idfkCourier
     *
     * @return \Admin\Entity\RMail
     */
    public function getIdfkCourier()
    {
        return $this->idfkCourier;
    }

    /**
     * Set idfkResponse
     *
     * @param \Admin\Entity\RCustomerResponse $idfkResponse
     *
     * @return RDunningProcess
     */
    public function setIdfkResponse(\Admin\Entity\RCustomerResponse $idfkResponse = null)
    {
        $this->idfkResponse = $idfkResponse;

        return $this;
    }

    /**
     * Get idfkResponse
     *
     * @return \Admin\Entity\RCustomerResponse
     */
    public function getIdfkResponse()
    {
        return $this->idfkResponse;
    }
}
