<?php

class ilggraphlib{
  protected $vertice_src  = array();
  protected $vertice_dest = array();
  protected $edge_status = array();

  public function add_graph_connection($id, $vert_src, $vert_dest, $edge_stat){
    $this->vertice_src[$id] = $vert_src;
    $this->vertice_dest[$id] = $vert_dest;
    $this->edge_status[$id] = $edge_stat; 
  }
  
}

?>
