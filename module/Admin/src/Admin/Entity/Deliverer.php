<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Deliverer
 *
 * @ORM\Table(name="deliverer")
 * @ORM\Entity
 */
class Deliverer
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idDeliverer", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $iddeliverer;

    /**
     * @var string
     *
     * @ORM\Column(name="nameDeliverer", type="string", length=255, nullable=true)
     */
    private $namedeliverer;



    /**
     * Get iddeliverer
     *
     * @return integer
     */
    public function getIddeliverer()
    {
        return $this->iddeliverer;
    }

    /**
     * Set namedeliverer
     *
     * @param string $namedeliverer
     *
     * @return Deliverer
     */
    public function setNamedeliverer($namedeliverer)
    {
        $this->namedeliverer = $namedeliverer;

        return $this;
    }

    /**
     * Get namedeliverer
     *
     * @return string
     */
    public function getNamedeliverer()
    {
        return $this->namedeliverer;
    }
}
