<?php

namespace Admin\Tools;


class SignatureTools {

    
    protected $em = null;
    
    public function getEntityManager() {
        if (null === $this->em) {
            $this->em = $this->getController ()->getServiceLocator ()->get ( 'doctrine.entitymanager.orm_default' );
        }
        return $this->em;
    }
}