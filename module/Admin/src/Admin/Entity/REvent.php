<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * REvent
 *
 * @ORM\Table(name="r_event")
 * @ORM\Entity
 */
class REvent
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_event", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idEvent;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_event", type="datetime", nullable=true)
     */
    private $dateEvent;

    /**
     * @var string
     *
     * @ORM\Column(name="type_event", type="string", length=255, nullable=true)
     */
    private $typeEvent;

    /**
     * @var string
     *
     * @ORM\Column(name="event", type="text", length=65535, nullable=true)
     */
    private $event;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfk_customer", type="bigint", nullable=true)
     */
    private $idfkCustomer;



    /**
     * Get idEvent
     *
     * @return integer
     */
    public function getIdEvent()
    {
        return $this->idEvent;
    }

    /**
     * Set dateEvent
     *
     * @param \DateTime $dateEvent
     *
     * @return REvent
     */
    public function setDateEvent($dateEvent)
    {
        $this->dateEvent = $dateEvent;

        return $this;
    }

    /**
     * Get dateEvent
     *
     * @return \DateTime
     */
    public function getDateEvent()
    {
        return $this->dateEvent;
    }

    /**
     * Set typeEvent
     *
     * @param string $typeEvent
     *
     * @return REvent
     */
    public function setTypeEvent($typeEvent)
    {
        $this->typeEvent = $typeEvent;

        return $this;
    }

    /**
     * Get typeEvent
     *
     * @return string
     */
    public function getTypeEvent()
    {
        return $this->typeEvent;
    }

    /**
     * Set event
     *
     * @param string $event
     *
     * @return REvent
     */
    public function setEvent($event)
    {
        $this->event = $event;

        return $this;
    }

    /**
     * Get event
     *
     * @return string
     */
    public function getEvent()
    {
        return $this->event;
    }

    /**
     * Set idfkCustomer
     *
     * @param integer $idfkCustomer
     *
     * @return REvent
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
}
