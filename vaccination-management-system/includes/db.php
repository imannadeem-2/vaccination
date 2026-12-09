<?php
require_once __DIR__ . '/../config.php';

/* Lightweight mysqli database layer. The project uses mysqli only (no PDO). */
class VaxCareResult {
    private $result; private $affected; private $insertId;
    public function __construct($result=null,$affected=0,$insertId=0){$this->result=$result;$this->affected=$affected;$this->insertId=$insertId;}
    public function fetch(){return $this->result instanceof mysqli_result ? ($this->result->fetch_assoc() ?: false) : false;}
    public function fetchAll(){if(!$this->result instanceof mysqli_result)return [];return $this->result->fetch_all(MYSQLI_ASSOC);}
    public function fetchColumn($column=0){$row=$this->fetch();if(!$row)return false;$values=array_values($row);return $values[$column]??false;}
    public function rowCount(){return $this->affected;}
}
class VaxCareStatement {
    private $connection; private $sql; private $result; private $affected=0; private $insertId=0;
    public function __construct($connection,$sql){$this->connection=$connection;$this->sql=$sql;}
    public function execute($params=[]){
        $stmt=$this->connection->prepare($this->sql);
        if(!$stmt)throw new PDOException('Database prepare failed: '.$this->connection->error);
        if($params){
            $types='';$values=[];
            foreach($params as $value){$types.=is_int($value)?'i':(is_float($value)?'d':'s');$values[]=$value;}
            $refs=[];foreach($values as $k=>&$v)$refs[$k]=&$v;
            array_unshift($refs,$types);
            if(!call_user_func_array([$stmt,'bind_param'],$refs))throw new PDOException('Database parameter binding failed.');
        }
        if(!$stmt->execute())throw new PDOException('Database query failed: '.$stmt->error);
        $this->affected=$stmt->affected_rows;$this->insertId=$stmt->insert_id;
        $this->result=$stmt->get_result();
        $stmt->close();
        return true;
    }
    public function fetch(){return $this->result instanceof mysqli_result ? ($this->result->fetch_assoc() ?: false) : false;}
    public function fetchAll(){return $this->result instanceof mysqli_result ? $this->result->fetch_all(MYSQLI_ASSOC) : [];}
    public function fetchColumn($column=0){$row=$this->fetch();if(!$row)return false;$v=array_values($row);return $v[$column]??false;}
    public function rowCount(){return $this->affected;}
}
class VaxCareDatabase {
    private $link;
    public function __construct(){
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->link=new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);
        if($this->link->connect_error)throw new PDOException('MySQL connection failed: '.$this->link->connect_error);
        $this->link->set_charset('utf8mb4');
    }
    public function prepare($sql){return new VaxCareStatement($this->link,$sql);}
    public function query($sql){
        $result=$this->link->query($sql);
        if($result===false)throw new PDOException('Database query failed: '.$this->link->error);
        return new VaxCareResult($result,$this->link->affected_rows,$this->link->insert_id);
    }
    public function lastInsertId(){return (string)$this->link->insert_id;}
    public function beginTransaction(){return $this->link->begin_transaction();}
    public function commit(){return $this->link->commit();}
    public function rollBack(){return $this->link->rollback();}
    public function inTransaction(){return $this->link->errno===0;}
}
function db(): VaxCareDatabase { static $connection=null; if($connection===null)$connection=new VaxCareDatabase(); return $connection; }
