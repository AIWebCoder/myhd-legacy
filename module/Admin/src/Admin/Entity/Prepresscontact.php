<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Prepresscontact
 *
 * @ORM\Table(name="prepresscontact", indexes={@ORM\Index(name="prepress_idPrepress", columns={"prepress_idPrepress"}), @ORM\Index(name="contact_idContact", columns={"contact_idContact"})})
 * @ORM\Entity
 */
class Prepresscontact
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idPrepressContact", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idprepresscontact;

    /**
     * @var \Admin\Entity\Contact
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Contact")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="contact_idContact", referencedColumnName="idContact")
     * })
     */
    private $contactcontact;

    /**
     * @var \Admin\Entity\Prepress
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Prepress")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="prepress_idPrepress", referencedColumnName="idPrepress")
     * })
     */
    private $prepressprepress;



    /**
     * Get idprepresscontact
     *
     * @return integer
     */
    public function getIdprepresscontact()
    {
        return $this->idprepresscontact;
    }

    /**
     * Set contactcontact
     *
     * @param \Admin\Entity\Contact $contactcontact
     *
     * @return Prepresscontact
     */
    public function setContactcontact(\Admin\Entity\Contact $contactcontact = null)
    {
        $this->contactcontact = $contactcontact;

        return $this;
    }

    /**
     * Get contactcontact
     *
     * @return \Admin\Entity\Contact
     */
    public function getContactcontact()
    {
        return $this->contactcontact;
    }

    /**
     * Set prepressprepress
     *
     * @param \Admin\Entity\Prepress $prepressprepress
     *
     * @return Prepresscontact
     */
    public function setPrepressprepress(\Admin\Entity\Prepress $prepressprepress = null)
    {
        $this->prepressprepress = $prepressprepress;

        return $this;
    }

    /**
     * Get prepressprepress
     *
     * @return \Admin\Entity\Prepress
     */
    public function getPrepressprepress()
    {
        return $this->prepressprepress;
    }
}
