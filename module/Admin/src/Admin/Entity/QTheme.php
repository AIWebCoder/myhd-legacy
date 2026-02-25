<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * QTheme
 *
 * @ORM\Table(name="q_theme")
 * @ORM\Entity
 */
class QTheme
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idTheme", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idtheme;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="creationDate", type="datetime", nullable=true)
     */
    private $creationdate;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=false)
     */
    private $name;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isActive", type="boolean", nullable=false)
     */
    private $isactive;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkuser", type="bigint", nullable=false)
     */
    private $idfkuser;



    /**
     * Get idtheme
     *
     * @return integer
     */
    public function getIdtheme()
    {
        return $this->idtheme;
    }

    /**
     * Set creationdate
     *
     * @param \DateTime $creationdate
     *
     * @return QTheme
     */
    public function setCreationdate($creationdate)
    {
        $this->creationdate = $creationdate;

        return $this;
    }

    /**
     * Get creationdate
     *
     * @return \DateTime
     */
    public function getCreationdate()
    {
        return $this->creationdate;
    }

    /**
     * Set name
     *
     * @param string $name
     *
     * @return QTheme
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
     * Set isactive
     *
     * @param boolean $isactive
     *
     * @return QTheme
     */
    public function setIsactive($isactive)
    {
        $this->isactive = $isactive;

        return $this;
    }

    /**
     * Get isactive
     *
     * @return boolean
     */
    public function getIsactive()
    {
        return $this->isactive;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return QTheme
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
}
