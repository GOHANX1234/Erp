<?php
require_once __DIR__ . '/database.php';

class DataProvider {
    private ?PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function isConnected(): bool { return $this->db !== null; }

    // ─── DASHBOARD ───────────────────────────────────────────
    public function getDashboardKpis(): array {
        if ($this->db) {
            try {
                $revenue = $this->db->query("SELECT COALESCE(SUM(amount),0) v FROM invoices WHERE status='Paid' AND MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())")->fetchColumn();
                $revPrev = $this->db->query("SELECT COALESCE(SUM(amount),0) v FROM invoices WHERE status='Paid' AND MONTH(created_at)=MONTH(NOW()-INTERVAL 1 MONTH) AND YEAR(created_at)=YEAR(NOW()-INTERVAL 1 MONTH)")->fetchColumn();
                $emps   = $this->db->query("SELECT COUNT(*) FROM employees WHERE status='Active'")->fetchColumn();
                $orders = $this->db->query("SELECT COUNT(*) FROM invoices WHERE status IN('Sent','Pending')")->fetchColumn();
                return compact('revenue','revPrev','emps','orders');
            } catch(Exception $e) {}
        }
        return ['revenue'=>684500,'revPrev'=>612000,'emps'=>1253,'orders'=>87];
    }

    public function getRecentTransactions(int $limit = 10): array {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT i.*, u.name as created_by_name FROM invoices i LEFT JOIN users u ON i.created_by=u.id ORDER BY i.created_at DESC LIMIT ?");
                $stmt->execute([$limit]);
                return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        return [
            ['invoice_no'=>'FEE-9201','client_name'=>'Aisha Patel (Gr.11)','notes'=>'Annual Tuition Fee','created_at'=>date('Y-m-d H:i:s',strtotime('-1 hour')),'amount'=>8500,'status'=>'Paid'],
            ['invoice_no'=>'FEE-9200','client_name'=>'Marcus Johnson (Gr.9)','notes'=>'Q3 Term Fee','created_at'=>date('Y-m-d H:i:s',strtotime('-3 hours')),'amount'=>4200,'status'=>'Paid'],
            ['invoice_no'=>'FEE-9199','client_name'=>'Priya Singh (Gr.12)','notes'=>'Exam & Lab Fee','created_at'=>date('Y-m-d H:i:s',strtotime('-1 day')),'amount'=>2800,'status'=>'Pending'],
            ['invoice_no'=>'FEE-9198','client_name'=>'Campus Utilities','notes'=>'Monthly Utility Bill','created_at'=>date('Y-m-d H:i:s',strtotime('-2 days')),'amount'=>-8300,'status'=>'Paid'],
            ['invoice_no'=>'FEE-9197','client_name'=>'Noah Williams (Gr.10)','notes'=>'Sports & Activity Fee','created_at'=>date('Y-m-d H:i:s',strtotime('-2 days')),'amount'=>1500,'status'=>'Paid'],
            ['invoice_no'=>'FEE-9196','client_name'=>'Sofia Torres (Gr.8)','notes'=>'Annual Tuition Fee','created_at'=>date('Y-m-d H:i:s',strtotime('-4 days')),'amount'=>7800,'status'=>'Overdue'],
            ['invoice_no'=>'FEE-9195','client_name'=>'Faculty Payroll — Jun','notes'=>'86 Staff Members','created_at'=>date('Y-m-d H:i:s',strtotime('-5 days')),'amount'=>-218000,'status'=>'Paid'],
            ['invoice_no'=>'FEE-9194','client_name'=>'Liam Okafor (Gr.11)','notes'=>'Library & Digital Fee','created_at'=>date('Y-m-d H:i:s',strtotime('-6 days')),'amount'=>950,'status'=>'Paid'],
        ];
    }

    public function getRevenueChart(): array {
        if ($this->db) {
            try {
                $stmt = $this->db->query("SELECT DATE_FORMAT(created_at,'%b') lbl, SUM(CASE WHEN amount>0 THEN amount ELSE 0 END) rev, SUM(CASE WHEN amount<0 THEN ABS(amount) ELSE 0 END) exp FROM invoices WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at,'%Y-%m') ORDER BY MIN(created_at)");
                return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        $labels=['Jan','Feb','Mar','Apr','May','Jun'];
        $rev=[420000,560000,498000,612000,641000,684500];
        $exp=[280000,310000,298000,325000,334000,348000];
        $r=[];
        foreach($labels as $i=>$l) $r[]=compact('l')+['rev'=>$rev[$i],'exp'=>$exp[$i]];
        return $r;
    }

    // ─── FACULTY / STAFF (was HR) ─────────────────────────────
    public function getEmployees(string $search='', string $dept=''): array {
        if ($this->db) {
            try {
                $sql = "SELECT e.*, u.name, u.email, u.role as sys_role, d.name as dept_name FROM employees e JOIN users u ON e.user_id=u.id LEFT JOIN departments d ON e.department_id=d.id WHERE 1=1";
                $params=[];
                if ($search) { $sql.=" AND (u.name LIKE ? OR u.email LIKE ? OR e.emp_code LIKE ?)"; $params=["%$search%","%$search%","%$search%"]; }
                if ($dept && $dept!=='All') { $sql.=" AND d.name=?"; $params[]=$dept; }
                $sql.=" ORDER BY u.name";
                $stmt=$this->db->prepare($sql); $stmt->execute($params); return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        $data=[
            ['emp_code'=>'FAC-001','name'=>'Dr. Sarah Mitchell','email'=>'sarah@educore.app','job_title'=>'Head of Sciences','dept_name'=>'Sciences','salary'=>72000,'status'=>'Active','hire_date'=>'2019-08-01'],
            ['emp_code'=>'FAC-002','name'=>'Mr. James Wilson','email'=>'james@educore.app','job_title'=>'Mathematics Teacher','dept_name'=>'Mathematics','salary'=>58000,'status'=>'Active','hire_date'=>'2021-07-15'],
            ['emp_code'=>'FAC-003','name'=>'Ms. Emily Chen','email'=>'emily@educore.app','job_title'=>'English Literature','dept_name'=>'Arts & Humanities','salary'=>54000,'status'=>'On Leave','hire_date'=>'2020-01-10'],
            ['emp_code'=>'FAC-004','name'=>'Mr. Marcus Thompson','email'=>'marcus@educore.app','job_title'=>'Physical Education','dept_name'=>'Sports','salary'=>49000,'status'=>'Active','hire_date'=>'2018-08-22'],
            ['emp_code'=>'FAC-005','name'=>'Dr. Priya Sharma','email'=>'priya@educore.app','job_title'=>'Computer Science','dept_name'=>'Sciences','salary'=>68000,'status'=>'Active','hire_date'=>'2022-07-05'],
            ['emp_code'=>'ADM-006','name'=>'Mr. Lucas Andrade','email'=>'lucas@educore.app','job_title'=>'Finance Officer','dept_name'=>'Administration','salary'=>52000,'status'=>'Active','hire_date'=>'2020-02-14'],
            ['emp_code'=>'ADM-007','name'=>'Ms. Aisha Okafor','email'=>'aisha@educore.app','job_title'=>'HR Manager','dept_name'=>'Administration','salary'=>56000,'status'=>'Active','hire_date'=>'2017-05-30'],
            ['emp_code'=>'LIB-008','name'=>'Mr. Noah Kim','email'=>'noah@educore.app','job_title'=>'Chief Librarian','dept_name'=>'Library','salary'=>46000,'status'=>'Active','hire_date'=>'2019-09-18'],
        ];
        if ($search) $data=array_filter($data,fn($e)=>stripos($e['name'],$search)!==false||stripos($e['email'],$search)!==false);
        if ($dept&&$dept!=='All') $data=array_filter($data,fn($e)=>$e['dept_name']===$dept);
        return array_values($data);
    }

    public function getLeaveRequests(): array {
        if ($this->db) {
            try {
                $stmt=$this->db->query("SELECT lr.*, u.name FROM leave_requests lr JOIN employees e ON lr.employee_id=e.id JOIN users u ON e.user_id=u.id WHERE lr.status='Pending' ORDER BY lr.created_at DESC LIMIT 10");
                return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        return [
            ['name'=>'Ms. Emily Chen','type'=>'Medical Leave','days'=>3,'from_date'=>date('Y-m-d',strtotime('+5 days')),'status'=>'Pending'],
            ['name'=>'Mr. Marcus T.','type'=>'Personal Leave','days'=>2,'from_date'=>date('Y-m-d',strtotime('+2 days')),'status'=>'Pending'],
            ['name'=>'Dr. Priya Sharma','type'=>'Conference Leave','days'=>4,'from_date'=>date('Y-m-d',strtotime('+8 days')),'status'=>'Pending'],
        ];
    }

    // ─── FEES / FINANCE ──────────────────────────────────────
    public function getInvoices(string $status=''): array {
        if ($this->db) {
            try {
                $sql="SELECT * FROM invoices WHERE 1=1"; $params=[];
                if ($status) { $sql.=" AND status=?"; $params[]=$status; }
                $sql.=" ORDER BY created_at DESC LIMIT 50";
                $stmt=$this->db->prepare($sql); $stmt->execute($params); return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        return [
            ['invoice_no'=>'FEE-9201','client_name'=>'Aisha Patel — Grade 11','amount'=>8500,'due_date'=>date('Y-m-d',strtotime('+5 days')),'status'=>'Paid','created_at'=>date('Y-m-d H:i:s',strtotime('-3 days'))],
            ['invoice_no'=>'FEE-9200','client_name'=>'Marcus Johnson — Grade 9','amount'=>4200,'due_date'=>date('Y-m-d',strtotime('+10 days')),'status'=>'Pending','created_at'=>date('Y-m-d H:i:s',strtotime('-1 day'))],
            ['invoice_no'=>'FEE-9199','client_name'=>'Sofia Torres — Grade 8','amount'=>7800,'due_date'=>date('Y-m-d',strtotime('-2 days')),'status'=>'Overdue','created_at'=>date('Y-m-d H:i:s',strtotime('-15 days'))],
            ['invoice_no'=>'FEE-9198','client_name'=>'Noah Williams — Grade 10','amount'=>6500,'due_date'=>date('Y-m-d',strtotime('+20 days')),'status'=>'Sent','created_at'=>date('Y-m-d H:i:s',strtotime('-2 days'))],
            ['invoice_no'=>'FEE-9197','client_name'=>'Liam Okafor — Grade 11','amount'=>8500,'due_date'=>date('Y-m-d',strtotime('-8 days')),'status'=>'Paid','created_at'=>date('Y-m-d H:i:s',strtotime('-20 days'))],
            ['invoice_no'=>'FEE-9196','client_name'=>'Emma Rodriguez — Grade 12','amount'=>9200,'due_date'=>date('Y-m-d',strtotime('+25 days')),'status'=>'Draft','created_at'=>date('Y-m-d H:i:s',strtotime('-1 day'))],
        ];
    }

    public function getFinanceKpis(): array {
        if ($this->db) {
            try {
                $revenue=$this->db->query("SELECT COALESCE(SUM(amount),0) FROM invoices WHERE status='Paid' AND amount>0 AND MONTH(created_at)=MONTH(NOW())")->fetchColumn();
                $expenses=$this->db->query("SELECT COALESCE(SUM(ABS(amount)),0) FROM expenses WHERE MONTH(expense_date)=MONTH(NOW())")->fetchColumn();
                $overdue=$this->db->query("SELECT COUNT(*) FROM invoices WHERE status='Overdue'")->fetchColumn();
                return ['revenue'=>$revenue,'expenses'=>$expenses,'profit'=>$revenue-$expenses,'overdue'=>$overdue];
            } catch(Exception $e) {}
        }
        return ['revenue'=>684500,'expenses'=>348000,'profit'=>336500,'overdue'=>12];
    }

    // ─── LIBRARY / ASSETS (was Inventory) ───────────────────
    public function getProducts(string $search='', string $category=''): array {
        if ($this->db) {
            try {
                $sql="SELECT * FROM products WHERE 1=1"; $params=[];
                if ($search) { $sql.=" AND (name LIKE ? OR sku LIKE ?)"; $params=["%$search%","%$search%"]; }
                if ($category&&$category!=='All') { $sql.=" AND category=?"; $params[]=$category; }
                $sql.=" ORDER BY name";
                $stmt=$this->db->prepare($sql); $stmt->execute($params); return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        $data=[
            ['sku'=>'BK-4521','name'=>'Advanced Mathematics — Grade 12','category'=>'Textbooks','stock'=>8,'min_stock'=>20,'unit_price'=>45,'status'=>'Critical'],
            ['sku'=>'BK-3812','name'=>'English Literature Anthology','category'=>'Textbooks','stock'=>-1,'min_stock'=>0,'unit_price'=>38,'status'=>'Available'],
            ['sku'=>'LAB-1102','name'=>'Digital Microscope Set','category'=>'Lab Equipment','stock'=>14,'min_stock'=>10,'unit_price'=>380,'status'=>'Available'],
            ['sku'=>'BK-2290','name'=>'Chemistry Reference — O Level','category'=>'Reference Books','stock'=>32,'min_stock'=>15,'unit_price'=>28,'status'=>'Available'],
            ['sku'=>'SPORT-440','name'=>'Basketball Set (6 balls)','category'=>'Sports','stock'=>3,'min_stock'=>5,'unit_price'=>180,'status'=>'Low'],
            ['sku'=>'IT-0881','name'=>'Dell Chromebook 14"','category'=>'Electronics','stock'=>0,'min_stock'=>10,'unit_price'=>420,'status'=>'Out of Stock'],
            ['sku'=>'BK-1905','name'=>'Biology for A-Level','category'=>'Textbooks','stock'=>45,'min_stock'=>20,'unit_price'=>42,'status'=>'Available'],
            ['sku'=>'FURN-320','name'=>'Student Desk & Chair Set','category'=>'Furniture','stock'=>12,'min_stock'=>8,'unit_price'=>220,'status'=>'Available'],
        ];
        if ($search) $data=array_filter($data,fn($p)=>stripos($p['name'],$search)!==false||stripos($p['sku'],$search)!==false);
        if ($category&&$category!=='All') $data=array_filter($data,fn($p)=>$p['category']===$category);
        return array_values($data);
    }

    // ─── ADMISSIONS (was CRM) ────────────────────────────────
    public function getDeals(): array {
        if ($this->db) {
            try {
                $stmt=$this->db->query("SELECT d.*, c.company, c.name as contact_name FROM deals d LEFT JOIN contacts c ON d.contact_id=c.id ORDER BY d.value DESC");
                return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        return [
            ['id'=>1,'company'=>'Arjun Mehta (Grade 9)','contact_name'=>'Parent: Ravi Mehta','value'=>8500,'stage'=>'Enrolled','probability'=>100],
            ['id'=>2,'company'=>'Sofia Rodriguez (Grade 11)','contact_name'=>'Parent: Maria Rodriguez','value'=>9200,'stage'=>'Offered','probability'=>85],
            ['id'=>3,'company'=>'Ethan Clarke (Grade 6)','contact_name'=>'Parent: James Clarke','value'=>6800,'stage'=>'Interview','probability'=>60],
            ['id'=>4,'company'=>'Zara Ahmed (Grade 10)','contact_name'=>'Parent: Khalid Ahmed','value'=>8500,'stage'=>'Assessment','probability'=>40],
            ['id'=>5,'company'=>'Lucas Park (Grade 8)','contact_name'=>'Parent: Ji-Woo Park','value'=>7500,'stage'=>'Enrolled','probability'=>100],
            ['id'=>6,'company'=>'Mia Thompson (Grade 12)','contact_name'=>'Parent: Sam Thompson','value'=>9200,'stage'=>'Applied','probability'=>30],
            ['id'=>7,'company'=>'Oliver Patel (Grade 7)','contact_name'=>'Parent: Priya Patel','value'=>6800,'stage'=>'Inquiry','probability'=>15],
        ];
    }

    // ─── ACADEMICS / COURSES (was Projects) ─────────────────
    public function getProjects(): array {
        if ($this->db) {
            try {
                $stmt=$this->db->query("SELECT p.*, u.name as lead_name FROM projects p LEFT JOIN users u ON p.lead_id=u.id ORDER BY p.created_at DESC");
                return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        return [
            ['id'=>1,'name'=>'Computer Science — Grade 11','team'=>'Sciences Dept.','progress'=>78,'status'=>'On Track','deadline'=>date('Y-m-d',strtotime('+42 days')),'priority'=>'High','budget'=>0,'lead_name'=>'Dr. Priya Sharma'],
            ['id'=>2,'name'=>'English Literature — Grade 9','team'=>'Arts & Humanities','progress'=>62,'status'=>'On Track','deadline'=>date('Y-m-d',strtotime('+38 days')),'priority'=>'Medium','budget'=>0,'lead_name'=>'Ms. Emily Chen'],
            ['id'=>3,'name'=>'Advanced Mathematics — Grade 12','team'=>'Mathematics Dept.','progress'=>91,'status'=>'Ahead','deadline'=>date('Y-m-d',strtotime('+14 days')),'priority'=>'Critical','budget'=>0,'lead_name'=>'Mr. James Wilson'],
            ['id'=>4,'name'=>'Biology Lab Program','team'=>'Sciences Dept.','progress'=>35,'status'=>'At Risk','deadline'=>date('Y-m-d',strtotime('+21 days')),'priority'=>'High','budget'=>0,'lead_name'=>'Dr. Sarah Mitchell'],
            ['id'=>5,'name'=>'Sports & Physical Education','team'=>'Sports Dept.','progress'=>55,'status'=>'On Track','deadline'=>date('Y-m-d',strtotime('+60 days')),'priority'=>'Medium','budget'=>0,'lead_name'=>'Mr. Marcus Thompson'],
            ['id'=>6,'name'=>'Annual Science Exhibition','team'=>'All Departments','progress'=>12,'status'=>'Planning','deadline'=>date('Y-m-d',strtotime('+90 days')),'priority'=>'High','budget'=>0,'lead_name'=>'Dr. Sarah Mitchell'],
        ];
    }

    public function getTasks(int $projectId=0): array {
        if ($this->db) {
            try {
                $sql="SELECT t.*, u.name as assignee_name FROM tasks t LEFT JOIN users u ON t.assigned_to=u.id";
                $params=[];
                if ($projectId) { $sql.=" WHERE t.project_id=?"; $params[]=$projectId; }
                $sql.=" ORDER BY t.due_date ASC LIMIT 20";
                $stmt=$this->db->prepare($sql); $stmt->execute($params); return $stmt->fetchAll();
            } catch(Exception $e) {}
        }
        return [
            ['id'=>1,'title'=>'Grade 11 Mid-Term Examination','assignee_name'=>'Dr. Priya Sharma','due_date'=>date('Y-m-d',strtotime('+3 days')),'priority'=>'Critical','status'=>'In Progress'],
            ['id'=>2,'title'=>'Lab Report Submission — Biology','assignee_name'=>'Dr. Sarah Mitchell','due_date'=>date('Y-m-d',strtotime('+7 days')),'priority'=>'High','status'=>'Todo'],
            ['id'=>3,'title'=>'Mathematics Assignment — Grade 12','assignee_name'=>'Mr. James Wilson','due_date'=>date('Y-m-d',strtotime('-1 days')),'priority'=>'Critical','status'=>'Done'],
            ['id'=>4,'title'=>'English Essay Evaluation','assignee_name'=>'Ms. Emily Chen','due_date'=>date('Y-m-d',strtotime('+10 days')),'priority'=>'Medium','status'=>'In Review'],
            ['id'=>5,'title'=>'Sports Day Planning','assignee_name'=>'Mr. Marcus Thompson','due_date'=>date('Y-m-d',strtotime('+20 days')),'priority'=>'Medium','status'=>'In Progress'],
        ];
    }

    // ─── SAVE ────────────────────────────────────────────────
    public function addEmployee(array $data): bool {
        if (!$this->db) return false;
        try {
            $hash = password_hash($data['password'] ?? 'changeme123', PASSWORD_BCRYPT);
            $this->db->beginTransaction();
            $stmt=$this->db->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,'Staff')");
            $stmt->execute([$data['name'],$data['email'],$hash]);
            $userId=$this->db->lastInsertId();
            $stmt2=$this->db->prepare("INSERT INTO employees (user_id,emp_code,department_id,job_title,salary,hire_date,status) VALUES (?,?,?,?,?,?,?)");
            $stmt2->execute([$userId,'FAC-'.str_pad(rand(100,999),3,'0',STR_PAD_LEFT),$data['dept_id']??null,$data['job_title'],$data['salary']??0,date('Y-m-d'),'Active']);
            $this->db->commit(); return true;
        } catch(Exception $e) { $this->db->rollBack(); return false; }
    }

    public function addInvoice(array $data): bool {
        if (!$this->db) return false;
        try {
            $no='FEE-'.strtoupper(substr(uniqid(),0,6));
            $stmt=$this->db->prepare("INSERT INTO invoices (invoice_no,client_name,amount,due_date,status,notes) VALUES (?,?,?,?,?,?)");
            return $stmt->execute([$no,$data['client_name'],$data['amount'],$data['due_date'],$data['status']??'Draft',$data['notes']??'']);
        } catch(Exception $e) { return false; }
    }

    public function addProduct(array $data): bool {
        if (!$this->db) return false;
        try {
            $stmt=$this->db->prepare("INSERT INTO products (sku,name,category,stock,min_stock,unit_price,status) VALUES (?,?,?,?,?,?,?)");
            $status = $data['stock']<=0 ? 'Out of Stock' : ($data['stock']<=$data['min_stock'] ? 'Low' : 'Available');
            return $stmt->execute([$data['sku'],$data['name'],$data['category'],$data['stock'],$data['min_stock']??0,$data['unit_price']??0,$status]);
        } catch(Exception $e) { return false; }
    }
}
