'Ext75311','Ext75532','Ext76399','EXT76694','EXT77361','EXT72452','EXT77499','EXT77337','Ext19138','EXT78779','EXT51881','EXT79034','Ext79081','Ext78874','EXT77554','Ext78503','Ext78298','EXT78622','Ext77920','Ext79124','Ext79149','EXT32466','EXT79181','EXT79001','Ext78877'


'NAVE DORADO','NAVE QUASAR','NAVE SYNERGY','NAVE PHOTON','NAVE SPHERICAL','NAVE GALACTIC','NAVE BUENA SUERTE','BAGHDAD','ERBIL','NAVE PULSAR','NAVE EQUINOX'

SELECT a.id,b.Fullname Marine,c.Fullname Techinal,d.Fullname Fleetdeck,e.Fullname Fleeteng,a.vessel FROM appraisal.dbo.fleet_mgnt a left join appraisal.dbo.login_detail b on a.marine=b.id left join appraisal.dbo.login_detail c on a.tech=c.id left join appraisal.dbo.login_detail d on a.fleet=d.id left join appraisal.dbo.login_detail e on a.fleeteng=e.id where a.stat='A' and a.id !='' order by a.id asc