<?php
/*Database Tables*/
define("LOGINDETAILS","working.dbo.cpt_login_detail");
define("ADMIN","working.dbo.cpt_admin_login_detail");
define("CREWDETAILS","working.dbo.cpt_crew_detail");
define("ORALTEST","working.dbo.cpt_or_questions_bank");
define("ORALTESTMASTER","working.dbo.cpt_or_questions_bank_master");
define("ORALTESTANS","working.dbo.cpt_or_test_ans_detail");
define("RANKMASTER","working.dbo.cpt_rank_master");
define("WRQUS","working.dbo.cpt_questions_bank");
define("WROPT","working.dbo.cpt_questions_bank_options_ans");
define("WROPTWRK","working.dbo.cpt_questions_bank_options_ans_work");
define("WRANS","working.dbo.cpt_test_ans_detail");
define("WRANSCUM","working.dbo.cpt_test_ans_cum_detail");
define("TESTMASTER","working.dbo.cpt_test_master");
define("REMARKS","working.dbo.cpt_remark_detail");
define("CREWVIEW","working.dbo.cpt_crew_view");
define("CREWVIEW1","working.dbo.cpt_crew_view_old");
define("CREWTRDATA","working.dbo.cpt_crew_tr_dt");

define("CREWDATA","working.dbo.cpt_crew_data");
define("TESTDETAIL","working.dbo.cpt_crew_test_detail");
define("HISTORY","working.dbo.cpt_history_detail");
define("TESTNAME","working.dbo.cpt_test_name");
define("RES","working.dbo.cpt_res_name");
define("TRAINING","working.dbo.cpt_tr_detail");
define("UPDATE","working.dbo.cpt_update_detail");    
define("AREAS","working.dbo.cpt_area_master");
define("TEST","working.dbo.cpt_test_name");
define("LEVEL","working.dbo.cpt_level_detail");
define("TYPE","working.dbo.cpt_type_detail");
define("SHIP","working.dbo.cpt_shiptype_detail");
define("MQUS","working.dbo.cpt_match_qus_bank");
define("MANS","working.dbo.cpt_match_ans_bank");
define("MARR","working.dbo.cpt_match_ans_arr");
define("MRES","working.dbo.cpt_match_test_detail");
define("REWRTEST","working.dbo.cpt_crew_wr_test_detail");
define("TESTMAS","working.dbo.cpt_test_mas");
define("WRQUSMASTER","working.dbo.cpt_questions_bank_master");
define("LEVELMASTER","working.dbo.cpt_level");
define("TYPEMASTER","working.dbo.cpt_type");
define("WRQUSMASTERWRK","working.dbo.cpt_questions_bank_master_work");
define("WRQUSWRK","working.dbo.cpt_questions_bank_work");

define("ORALTESTMASTERMAN","working.dbo.cpt_or_questions_bank_master_man");
define("ORALTESTMAN","working.dbo.cpt_or_questions_bank_man");

define("WRQUSMASTERMAN","working.dbo.cpt_questions_bank_master_man");
define("WRQUSMAN","working.dbo.cpt_questions_bank_man");
define("WROPTMAN","working.dbo.cpt_questions_bank_options_ans_man");






define("VODMT","working.dbo.cpt_vod_table");
define("VODAREACUM","working.dbo.cpt_vod_area_cum");
define("VODAREA","working.dbo.cpt_vod_area");
define("VODTR","working.dbo.cpt_vod_tr");

define("APPTR","working.dbo.cpt_training_app_detail");

define("APPTRAIN","working.dbo.cpt_app_tr");
define("VESSEL","working.dbo.cpt_vessel_detail");
define("VESSELMASTER","working.dbo.cpt_vessl_detail");
define("SIGNOFF","working.dbo.cpt_sign_detail");
define("APPRANK","working.dbo.cpt_app_rnk");
define("APPTRAINNEED","working.dbo.app_tr_detail");
define("APPTRAINNEEDCUM","working.dbo.app_tr_detail_cum");


define("WTEMP","working.dbo.cpt_wr_test_temp_detail");
define("OTEMP","working.dbo.cpt_or_test_temp_detail");


define("TRAININGRANK","working.dbo.cpt_tr_rank_detail");
define("TRAININGTYPE","working.dbo.cpt_tr_type_detail");
define("TRAININGMATRIX","working.dbo.cpt_training_mt");
define("TRAININGMATRIXNEW","working.dbo.cpt_training_mt_new");
define("TRAININGMATRIXDETAIL","working.dbo.cpt_training_mt_detail");
define("TRAININGMATRIXDETAILNEW","working.dbo.cpt_training_mt_detail_new");



define("TRAININGFINISHED","working.dbo.cpt_training_detail");

define("TRAININGFINISHEDNEW","working.dbo.cpt_training_detail_new");

define("ORALREEVALUATION","working.dbo.cpt_or_re");





define("RELEIFPLANNER","working.dbo.cpt_releif");
define("INTERVIEWPLANNER","working.dbo.cpt_int_planner");
define("INTERVIEWTYPE","working.dbo.cpt_int_typ");
define("INTERVIEWDEPT","working.dbo.cpt_int_dept");
define("INTERVIEWFOR","working.dbo.cpt_int_for");
define("INTERVIEWOFFICE","working.dbo.cpt_int_office");
define("INTERVIEWTIMESLOT","working.dbo.cpt_int_tm_slt");


define("EFUNCTION","working.dbo.e_fn");
define("EAREA","working.dbo.e_ar");
define("ERESULT","working.dbo.e_rst");
define("ERECORD","working.dbo.e_sh_dt");



define("TOSFUNCTION","working.dbo.cpt_tos_fn");
define("TOSQUESTION","working.dbo.cpt_tos_qus");
define("TOSANSWER","working.dbo.cpt_tos_ans");

define("DCFUNCTION","working.dbo.cpt_dk_fn");
define("DCQUESTION","working.dbo.cpt_dk_qus");
define("DCANSWER","working.dbo.cpt_dk_ans");

define("EDFUNCTION","working.dbo.cpt_eg_fn");
define("EDQUESTION","working.dbo.cpt_eg_qus");
define("EDANSWER","working.dbo.cpt_eg_ans");

define("DNSFUNCTION","working.dbo.cpt_dns_fn");
define("DNSQUESTION","working.dbo.cpt_dns_qus");
define("DNSANSWER","working.dbo.cpt_dns_ans");

define("NMFUNCTION","working.dbo.cpt_nm_fn");
define("NMQUESTION","working.dbo.cpt_nm_qus");
define("NMANSWER","working.dbo.cpt_nm_ans");
define("NMTYPE","working.dbo.cpt_nm_type");
define("NMHISTORY","working.dbo.cpt_nm_history_detail");
define("NMLOGIN","working.dbo.cpt_nm_login_detail");
define("NMMASTER","working.dbo.cpt_nm_detail");
define("NMWRITTEN","working.dbo.cpt_nm_test_ans_detail");
define("NMWTEMP","working.dbo.cpt_nm_wr_test_temp_detail");
define("NMWRITTENTT","working.dbo.cpt_nm_test_ans_cum_detail");


define("VERIFYNEW","working.dbo.ver_new");
define("VERIFYPROMOTION","working.dbo.ver_pro");
define("VERIFYOTHERS","working.dbo.ver_oths");
define("PSYCHOMETRIC","working.dbo.ver_psych");


define("ATTORALTEST","working.dbo.cpt_or_questions_app_bank");
define("ATTORALTESTMASTER","working.dbo.cpt_or_questions_app_bank_master");
define("ATTORALTESTANS","working.dbo.cpt_or_test_app_ans_detail");
define("OAPTEMP","working.dbo.cpt_or_app_test_temp_detail");

define("TRAININGCALENDAR","working.dbo.training_calendar_dt");
define("TRAININGPLANNER","working.dbo.training_planner");
define("TRAININGMATRIXDET","working.dbo.training_det");

define("PJFPLANNER","working.dbo.pjf_planner");
define("GROUP","working.dbo.cpt_group_name");

define("FSE","working.dbo.flag_state");
define("FLAG","working.dbo.flag_name");
define("PIC","working.dbo.flag_pic");
define("POPIC","working.dbo.flag_pic_po");
define("ENDORSEMENT","working.dbo.flag_endorsement");
define("FLAGSTATUS","working.dbo.flag_status_details");
define("FLAGNAME","working.dbo.flag_name_new");
define("FLAGVESSEL","working.dbo.flag_vessel");



define("CBA","working.dbo.cba_details");

define("ROOMMASTER","working.dbo.room_detail");
define("ROOMDETAIL","working.dbo.room_booking_details");

define("TRAININGCALENDARMAN","working.dbo.training_calendar_dt_man");
define("TRAININGPLANNERMAN","working.dbo.training_planner_man");
define("TRAININGMATRIXDETMAN","working.dbo.training_det_man");



define("USSTATUS","working.dbo.us_status");
define("USPLANNER","working.dbo.us_visa_details");
define("USVISATYPE","working.dbo.us_visa_typ");
define("USCOMPANY","working.dbo.us_company");
define("USTEAM","working.dbo.us_team");
define("USAPPROVAL","working.dbo.us_approver");
define("USLOCATION","working.dbo.us_location");
define("USCATEGORY","working.dbo.us_category");

define("RISKLEVEL","working.dbo.risk_lvl");
define("ISSUEPLANNER","working.dbo.manning_issue_planner");
define("ISSUESUPERS","working.dbo.iss_supers");
define("ISSUEVESSELTYPE","working.dbo.iss_vssl_typ");
define("ISSUECATEGORY","working.dbo.iss_cat_details");
define("ISSUEDOC","working.dbo.iss_doc");

define("ANNVPLANNER","working.dbo.anniv_details");
define("DEBRIEFPLANNER","working.dbo.debrief_planner");
define("DEBRIEFQSTAT","working.dbo.debrief_qstat");
define("DEBRIEFSTAT","working.dbo.debrief_stat");
define("DEBRIEFTEAM","working.dbo.debrief_team");
define("DEBRIEFTSTAT","working.dbo.debrief_tstat");
define("DEBRIEFDG","working.dbo.dg_data");
define("DEBRIEFNEW","working.dbo.debrief_planner_test");


define("VISACOUNTRY","working.dbo.visa_country_details");
define("VISALOCATION","working.dbo.visa_location_details");
define("VISAOFFICE","working.dbo.visa_office_details");
define("VISAREQUEST","working.dbo.visa_request_details");
define("VISASTATUS","working.dbo.visa_status_details");
define("VISATYPE","working.dbo.visa_type_details");
define("VISADETAIL","working.dbo.visa_details");
define("VISAVENDOR","working.dbo.visa_vendor_details");
define("VISADOC","working.dbo.visa_doc_details");
define("VISASTATE","working.dbo.visa_state_details");
define("VISAPAYMENTSTATUS","working.dbo.visa_payment_status_details");
define("VISAMANAGERSTATUS","working.dbo.visa_manager_status_details");
define("VISACOMPANY","working.dbo.visa_comp_details");


define("PYSCHOCOMPANY","working.dbo.psy_comp_details");
define("PYSCHOLOCATION","working.dbo.psy_loc_details");
define("PYSCHORANK","working.dbo.psy_rnk_details");
define("PYSCHOSTATUS","working.dbo.psy_stat_details");
define("PYSCHODETAILS","working.dbo.psy_main_details");

define("OTP","working.dbo.email_otp");
?>
 