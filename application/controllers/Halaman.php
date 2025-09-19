<?php
class Halaman extends CI_Controller
{
    function index()
    {
        $this->load->view('login_view');
    }

    function proseslogin()
    {
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    // Query untuk mencari user berdasarkan username
    $sql = "SELECT * FROM tblogin WHERE userName = ?";
    $query = $this->db->query($sql, array($username));

    if ($query->num_rows() > 0) {
        $data = $query->row();

        // Perbandingan langsung password
        if ($data->password === $password) {
            $array = array(
                'kodeLogin' => $data->kodeLogin,
                'userName' => $data->userName,
                'namaLengkap' => $data->namaLengkap,
                'level' => $data->level,
            );
            $this->session->set_userdata($array);
            redirect('dashboard/admin', 'refresh');
        } else {
            $this->session->set_flashdata('pesan', 'Password Salah...');
            redirect('halaman', 'refresh');
        }
    } else {
        $this->session->set_flashdata('pesan', 'Username dan Password Salah...');
        redirect('halaman', 'refresh');
    }
    }

}
?>
