<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use Notifiable;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'date_of_birth',
        'phone',
        'gender',
        'profile_picture',
        'role',
        'is_active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function isAdmin(){
        return $this->role === 'admin';
    }
    public function isDoctor(){
        return $this->role === 'doctor';
    }
    public function isPatient(){
        return $this->role === 'patient';
    }
    public function isLabSupervisor(){
        return $this->role === 'lab_supervisor';
    }
    public function isPharmacist(){
        return $this->role === 'pharmacist';
    }
    public function doctorprofile(){
        return $this->hasOne(DoctorProfile::class);
    }
    public function doctorslots(){
        return $this->hasMany(DoctorSlots::class, 'doctor_id');
    }
    public function unavailabilities(){
        return $this->hasMany(DoctorUnavailability::class, 'doctor_id');
    }
    public function patientAppointments(){
        return $this->hasMany(Appointment::class, 'patient_id');
    }
    public function doctorAppointment(){
        return $this->hasMany(Appointment::class, 'doctor_id');
    }
    public function orders(){
        return $this->hasMany(Order::class, 'patient_id');
    }
}
