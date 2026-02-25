<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RIndiceStatistics
 *
 * @ORM\Table(name="r_indice_statistics")
 * @ORM\Entity
 */
class RIndiceStatistics
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_indice", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idIndice;

    /**
     * @var string
     *
     * @ORM\Column(name="code_indice", type="string", length=45, nullable=false)
     */
    private $codeIndice;

    /**
     * @var string
     *
     * @ORM\Column(name="label_indice", type="string", length=255, nullable=false)
     */
    private $labelIndice;



    /**
     * Get idIndice
     *
     * @return integer
     */
    public function getIdIndice()
    {
        return $this->idIndice;
    }

    /**
     * Set codeIndice
     *
     * @param string $codeIndice
     *
     * @return RIndiceStatistics
     */
    public function setCodeIndice($codeIndice)
    {
        $this->codeIndice = $codeIndice;

        return $this;
    }

    /**
     * Get codeIndice
     *
     * @return string
     */
    public function getCodeIndice()
    {
        return $this->codeIndice;
    }

    /**
     * Set labelIndice
     *
     * @param string $labelIndice
     *
     * @return RIndiceStatistics
     */
    public function setLabelIndice($labelIndice)
    {
        $this->labelIndice = $labelIndice;

        return $this;
    }

    /**
     * Get labelIndice
     *
     * @return string
     */
    public function getLabelIndice()
    {
        return $this->labelIndice;
    }
}
