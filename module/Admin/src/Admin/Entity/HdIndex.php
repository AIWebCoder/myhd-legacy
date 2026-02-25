<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdIndex
 *
 * @ORM\Table(name="hd_index")
 * @ORM\Entity
 */
class HdIndex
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
     * @var integer
     *
     * @ORM\Column(name="hdIndex", type="bigint", nullable=false)
     */
    private $hdindex;

    /**
     * @var string
     *
     * @ORM\Column(name="typeIndex", type="string", length=45, nullable=false)
     */
    private $typeindex;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateIndex", type="datetime", nullable=true)
     */
    private $dateindex;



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
     * Set hdindex
     *
     * @param integer $hdindex
     *
     * @return HdIndex
     */
    public function setHdindex($hdindex)
    {
        $this->hdindex = $hdindex;

        return $this;
    }

    /**
     * Get hdindex
     *
     * @return integer
     */
    public function getHdindex()
    {
        return $this->hdindex;
    }

    /**
     * Set typeindex
     *
     * @param string $typeindex
     *
     * @return HdIndex
     */
    public function setTypeindex($typeindex)
    {
        $this->typeindex = $typeindex;

        return $this;
    }

    /**
     * Get typeindex
     *
     * @return string
     */
    public function getTypeindex()
    {
        return $this->typeindex;
    }

    /**
     * Set dateindex
     *
     * @param \DateTime $dateindex
     *
     * @return HdIndex
     */
    public function setDateindex($dateindex)
    {
        $this->dateindex = $dateindex;

        return $this;
    }

    /**
     * Get dateindex
     *
     * @return \DateTime
     */
    public function getDateindex()
    {
        return $this->dateindex;
    }
}
