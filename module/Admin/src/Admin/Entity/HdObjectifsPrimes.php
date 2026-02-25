<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdObjectifsPrimes
 *
 * @ORM\Table(name="hd_objectifs_primes", indexes={@ORM\Index(name="idfkindicator", columns={"idfkindicator"})})
 * @ORM\Entity
 */
class HdObjectifsPrimes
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
     * @ORM\Column(name="typeData", type="string", length=45, nullable=false)
     */
    private $typedata;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_01", type="integer", nullable=false)
     */
    private $m01;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_02", type="integer", nullable=false)
     */
    private $m02;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_03", type="integer", nullable=false)
     */
    private $m03;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_04", type="integer", nullable=false)
     */
    private $m04;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_05", type="integer", nullable=false)
     */
    private $m05;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_06", type="integer", nullable=false)
     */
    private $m06;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_07", type="integer", nullable=false)
     */
    private $m07;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_08", type="integer", nullable=false)
     */
    private $m08;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_09", type="integer", nullable=false)
     */
    private $m09;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_10", type="integer", nullable=false)
     */
    private $m10;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_11", type="integer", nullable=false)
     */
    private $m11;

    /**
     * @var integer
     *
     * @ORM\Column(name="m_12", type="integer", nullable=false)
     */
    private $m12;

    /**
     * @var integer
     *
     * @ORM\Column(name="year", type="integer", nullable=false)
     */
    private $year;

    /**
     * @var string
     *
     * @ORM\Column(name="codeCom", type="string", length=45, nullable=true)
     */
    private $codecom;

    /**
     * @var integer
     *
     * @ORM\Column(name="seuil", type="integer", nullable=true)
     */
    private $seuil;

    /**
     * @var \Admin\Entity\HdIndicator
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdIndicator")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfkindicator", referencedColumnName="id")
     * })
     */
    private $idfkindicator;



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
     * Set typedata
     *
     * @param string $typedata
     *
     * @return HdObjectifsPrimes
     */
    public function setTypedata($typedata)
    {
        $this->typedata = $typedata;

        return $this;
    }

    /**
     * Get typedata
     *
     * @return string
     */
    public function getTypedata()
    {
        return $this->typedata;
    }

    /**
     * Set m01
     *
     * @param integer $m01
     *
     * @return HdObjectifsPrimes
     */
    public function setM01($m01)
    {
        $this->m01 = $m01;

        return $this;
    }

    /**
     * Get m01
     *
     * @return integer
     */
    public function getM01()
    {
        return $this->m01;
    }

    /**
     * Set m02
     *
     * @param integer $m02
     *
     * @return HdObjectifsPrimes
     */
    public function setM02($m02)
    {
        $this->m02 = $m02;

        return $this;
    }

    /**
     * Get m02
     *
     * @return integer
     */
    public function getM02()
    {
        return $this->m02;
    }

    /**
     * Set m03
     *
     * @param integer $m03
     *
     * @return HdObjectifsPrimes
     */
    public function setM03($m03)
    {
        $this->m03 = $m03;

        return $this;
    }

    /**
     * Get m03
     *
     * @return integer
     */
    public function getM03()
    {
        return $this->m03;
    }

    /**
     * Set m04
     *
     * @param integer $m04
     *
     * @return HdObjectifsPrimes
     */
    public function setM04($m04)
    {
        $this->m04 = $m04;

        return $this;
    }

    /**
     * Get m04
     *
     * @return integer
     */
    public function getM04()
    {
        return $this->m04;
    }

    /**
     * Set m05
     *
     * @param integer $m05
     *
     * @return HdObjectifsPrimes
     */
    public function setM05($m05)
    {
        $this->m05 = $m05;

        return $this;
    }

    /**
     * Get m05
     *
     * @return integer
     */
    public function getM05()
    {
        return $this->m05;
    }

    /**
     * Set m06
     *
     * @param integer $m06
     *
     * @return HdObjectifsPrimes
     */
    public function setM06($m06)
    {
        $this->m06 = $m06;

        return $this;
    }

    /**
     * Get m06
     *
     * @return integer
     */
    public function getM06()
    {
        return $this->m06;
    }

    /**
     * Set m07
     *
     * @param integer $m07
     *
     * @return HdObjectifsPrimes
     */
    public function setM07($m07)
    {
        $this->m07 = $m07;

        return $this;
    }

    /**
     * Get m07
     *
     * @return integer
     */
    public function getM07()
    {
        return $this->m07;
    }

    /**
     * Set m08
     *
     * @param integer $m08
     *
     * @return HdObjectifsPrimes
     */
    public function setM08($m08)
    {
        $this->m08 = $m08;

        return $this;
    }

    /**
     * Get m08
     *
     * @return integer
     */
    public function getM08()
    {
        return $this->m08;
    }

    /**
     * Set m09
     *
     * @param integer $m09
     *
     * @return HdObjectifsPrimes
     */
    public function setM09($m09)
    {
        $this->m09 = $m09;

        return $this;
    }

    /**
     * Get m09
     *
     * @return integer
     */
    public function getM09()
    {
        return $this->m09;
    }

    /**
     * Set m10
     *
     * @param integer $m10
     *
     * @return HdObjectifsPrimes
     */
    public function setM10($m10)
    {
        $this->m10 = $m10;

        return $this;
    }

    /**
     * Get m10
     *
     * @return integer
     */
    public function getM10()
    {
        return $this->m10;
    }

    /**
     * Set m11
     *
     * @param integer $m11
     *
     * @return HdObjectifsPrimes
     */
    public function setM11($m11)
    {
        $this->m11 = $m11;

        return $this;
    }

    /**
     * Get m11
     *
     * @return integer
     */
    public function getM11()
    {
        return $this->m11;
    }

    /**
     * Set m12
     *
     * @param integer $m12
     *
     * @return HdObjectifsPrimes
     */
    public function setM12($m12)
    {
        $this->m12 = $m12;

        return $this;
    }

    /**
     * Get m12
     *
     * @return integer
     */
    public function getM12()
    {
        return $this->m12;
    }

    /**
     * Set year
     *
     * @param integer $year
     *
     * @return HdObjectifsPrimes
     */
    public function setYear($year)
    {
        $this->year = $year;

        return $this;
    }

    /**
     * Get year
     *
     * @return integer
     */
    public function getYear()
    {
        return $this->year;
    }

    /**
     * Set codecom
     *
     * @param string $codecom
     *
     * @return HdObjectifsPrimes
     */
    public function setCodecom($codecom)
    {
        $this->codecom = $codecom;

        return $this;
    }

    /**
     * Get codecom
     *
     * @return string
     */
    public function getCodecom()
    {
        return $this->codecom;
    }

    /**
     * Set seuil
     *
     * @param integer $seuil
     *
     * @return HdObjectifsPrimes
     */
    public function setSeuil($seuil)
    {
        $this->seuil = $seuil;

        return $this;
    }

    /**
     * Get seuil
     *
     * @return integer
     */
    public function getSeuil()
    {
        return $this->seuil;
    }

    /**
     * Set idfkindicator
     *
     * @param \Admin\Entity\HdIndicator $idfkindicator
     *
     * @return HdObjectifsPrimes
     */
    public function setIdfkindicator(\Admin\Entity\HdIndicator $idfkindicator = null)
    {
        $this->idfkindicator = $idfkindicator;

        return $this;
    }

    /**
     * Get idfkindicator
     *
     * @return \Admin\Entity\HdIndicator
     */
    public function getIdfkindicator()
    {
        return $this->idfkindicator;
    }
}
