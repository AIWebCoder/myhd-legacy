<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Permission
 *
 * @ORM\Table(name="permission", indexes={@ORM\Index(name="profil_id", columns={"profileid"})})
 * @ORM\Entity
 */
class Permission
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
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=45, nullable=false)
     */
    private $name;

    /**
     * @var \Admin\Entity\Profile
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Profile")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="profileid", referencedColumnName="idProfile")
     * })
     */
    private $profileid;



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
     * Set name
     *
     * @param string $name
     *
     * @return Permission
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set profileid
     *
     * @param \Admin\Entity\Profile $profileid
     *
     * @return Permission
     */
    public function setProfileid(\Admin\Entity\Profile $profileid = null)
    {
        $this->profileid = $profileid;

        return $this;
    }

    /**
     * Get profileid
     *
     * @return \Admin\Entity\Profile
     */
    public function getProfileid()
    {
        return $this->profileid;
    }
}
