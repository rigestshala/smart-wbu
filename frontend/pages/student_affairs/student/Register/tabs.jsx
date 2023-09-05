import InformationCircleIcon from '@/icons/InformationCircleIcon'
import MoneyIcon from '@/icons/MoneyIcon'
import CameraIcon from '@/icons/CameraIcon'
import AcademicCapIcon from '@/icons/AcademicCapIcon'
import BookOpenIcon from '@/icons/BookOpenIcon'
import Translate2Icon from '@/icons/Translate2Icon'
import DocumentDuplicateIcon from '@/icons/DocumentDuplicateIcon'
import UserGroupIcon from '@/icons/UserGroupIcon'
import BadgeIcon from '@/icons/BadgeIcon'
import LocationIcon from '@/icons/LocationIcon'

import GeneralInfo from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import Family from '@/pages/student_affairs/student/Register/Tabs/Family'
import FamilyAddress from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import StudentAddress from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import LanguageInfo from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import HighSchool from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import PreviousUniversity from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import Documents from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import Photo from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import Scholarship from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'
import RegistrationInfo from '@/pages/student_affairs/student/Register/Tabs/GeneralInfo'

export default [
    {
        'key': 'general_info',
        'label': 'General Info',
        'icon': BadgeIcon,
        'component': GeneralInfo,
        'fields': [
            'first_name',
            'last_name',
            'father_name',
            'gender',
            'birthdate',
            'birthplace_district',
            'birthplace_municipality',
            'birthplace_city',
            'birthplace_country_id',
            'id_document_type',
            'id_personal_number',
            'marital_status',
            'blood',
            'citizenship',
            'secondary_citizenship',
            'personal_email',
            'phone',
        ]
    },
    {
        'key': 'family',
        'label': 'Family',
        'icon': UserGroupIcon,
        'component': Family,
        'fields': [
            'father_phone',
            'father_profession',
            'father_current_occupation',
            'mother_phone',
            'mother_profession',
            'mother_current_occupation',
            'home_phone',
        ]
    },
    {
        'key': 'family_address',
        'label': 'Family Address',
        'icon': LocationIcon,
        'component': FamilyAddress,
        'fields': [
            'family_address',
            'family_address_city',
            'family_address_district',
            'family_address_municipality',
            'family_address_country_id',
        ]
    },
    {
        'key': 'student_address',
        'label': 'Student Address',
        'icon': LocationIcon,
        'component': StudentAddress,
        'fields': [
            'address',
            'address_city',
            'address_district',
            'address_municipality',
            'address_country_id',
        ]
    },
    {
        'key': 'language_info',
        'label': 'Language Info',
        'icon': Translate2Icon,
        'component': LanguageInfo,
        // 'fields': array_keys($errors->get('language.*')),
    },
    {
        'key': 'high_school',
        'label': 'High School',
        'icon': BookOpenIcon,
        'component': HighSchool,
        'fields': [
            'high_school.school_name',
            'high_school.school_type',
            'high_school.school_city',
            'high_school.school_country_id',
            'high_school.graduation_date',
            'high_school.average',
            'high_school.average_vkm',
            'high_school.study_language_id',
            'high_school.diploma_no',
            'high_school.matriculation_no',
        ]
    },
    {
        'key': 'previous_university',
        'label': 'Previous University',
        'icon': AcademicCapIcon,
        'component': PreviousUniversity,
        'fields': [
            'university.school_name',
            'university.school_city',
            'university.school_country_id',
            'university.graduation_date',
            'university.average',
            'university.study_language_id',
            'university.diploma_no',
            'university.faculty',
            'university.department',
            'university.program',
            'university.matriculation_no',
        ]
    },
    {
        'key': 'documents',
        'label': 'Documents',
        'icon': DocumentDuplicateIcon,
        'component': Documents,
        'fields': []
    },
    {
        'key': 'photo',
        'label': 'Photo',
        'icon': CameraIcon,
        'component':Photo,
        'fields': [
            'photo',
        ]
    },
    {
        'key': 'scholarship',
        'label': 'Scholarship',
        'icon': MoneyIcon,
        'component': Scholarship,
        'fields': [
            'discount_percent',
            'scholarship_id',
            'scholarship_percent',
        ]
    },
    {
        'key': 'registration_info',
        'label': 'Registration Info',
        'icon': InformationCircleIcon,
        'component': RegistrationInfo,
        'fields': [
            'matricullation_number',
            'reg_date',
            'graduated_from_beder',
            'email',
        ]
    },
]