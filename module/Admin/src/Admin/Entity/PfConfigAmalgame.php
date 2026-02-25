<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfConfigAmalgame
 *
 * @ORM\Table(name="pf_config_amalgame")
 * @ORM\Entity
 */
class PfConfigAmalgame
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_config_amalgame", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idConfigAmalgame;

    /**
     * @var integer
     *
     * @ORM\Column(name="nb_commandes_declenchement", type="integer", nullable=false)
     */
    private $nbCommandesDeclenchement;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite_declenchement", type="integer", nullable=false)
     */
    private $quantiteDeclenchement;



    /**
     * Get idConfigAmalgame
     *
     * @return integer
     */
    public function getIdConfigAmalgame()
    {
        return $this->idConfigAmalgame;
    }

    /**
     * Set nbCommandesDeclenchement
     *
     * @param integer $nbCommandesDeclenchement
     *
     * @return PfConfigAmalgame
     */
    public function setNbCommandesDeclenchement($nbCommandesDeclenchement)
    {
        $this->nbCommandesDeclenchement = $nbCommandesDeclenchement;

        return $this;
    }

    /**
     * Get nbCommandesDeclenchement
     *
     * @return integer
     */
    public function getNbCommandesDeclenchement()
    {
        return $this->nbCommandesDeclenchement;
    }

    /**
     * Set quantiteDeclenchement
     *
     * @param integer $quantiteDeclenchement
     *
     * @return PfConfigAmalgame
     */
    public function setQuantiteDeclenchement($quantiteDeclenchement)
    {
        $this->quantiteDeclenchement = $quantiteDeclenchement;

        return $this;
    }

    /**
     * Get quantiteDeclenchement
     *
     * @return integer
     */
    public function getQuantiteDeclenchement()
    {
        return $this->quantiteDeclenchement;
    }
}
