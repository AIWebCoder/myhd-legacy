<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Profile
 *
 * @ORM\Table(name="profile")
 * @ORM\Entity
 */
class Profile
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idProfile", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idprofile;

    /**
     * @var string
     *
     * @ORM\Column(name="nameprofile", type="string", length=45, nullable=false)
     */
    private $nameprofile;



    /**
     * Get idprofile
     *
     * @return integer
     */
    public function getIdprofile()
    {
        return $this->idprofile;
    }

    /**
     * Set nameprofile
     *
     * @param string $nameprofile
     *
     * @return Profile
     */
    public function setNameprofile($nameprofile)
    {
        $this->nameprofile = $nameprofile;

        return $this;
    }

    /**
     * Get nameprofile
     *
     * @return string
     */
    public function getNameprofile()
    {
        return $this->nameprofile;
    }
}
