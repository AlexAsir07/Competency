USE [working]
GO

/****** Object:  Table [dbo].[flag_state]    Script Date: 09/30/2021 15:52:53 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

SET ANSI_PADDING ON
GO

CREATE TABLE [dbo].[flag_state](
	[id] [int] IDENTITY(1,1) NOT NULL,
	[cr_cd] [varchar](max) NOT NULL,
	[name] [varchar](max) NULL,
	[rnk] [varchar](max) NULL,
	[vssl] [varchar](max) NULL,
	[flag] [int] NOT NULL,
	[ty_ed] [int] NOT NULL,
	[doa] [date] NULL,
	[ex_cra] [date] NULL,
	[f_trm] [date] NULL,
	[status] [varchar](max) NULL,
	[sft_vssl] [date] NULL,
	[rft_vssl] [date] NULL,
	[pic] [varchar](max) NULL,
	[stat] [varchar](50) NULL,
	[add_by] [varchar](max) NULL,
	[add_on] [datetime] NULL,
	[edit_by] [varchar](max) NULL,
	[edit_on] [datetime] NULL,
	[l_name] [varchar](max) NULL,
	[rem] [varchar](max) NULL,
 CONSTRAINT [PK_flag_state] PRIMARY KEY CLUSTERED 
(
	[id] ASC
)WITH (PAD_INDEX  = OFF, STATISTICS_NORECOMPUTE  = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS  = ON, ALLOW_PAGE_LOCKS  = ON) ON [PRIMARY]
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]

GO

SET ANSI_PADDING OFF
GO




USE [working]
GO

/****** Object:  Table [dbo].[flag_pic]    Script Date: 09/30/2021 15:53:27 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

SET ANSI_PADDING ON
GO

CREATE TABLE [dbo].[flag_pic](
	[id] [int] IDENTITY(1,1) NOT NULL,
	[name] [varchar](max) NULL,
	[stat] [varchar](50) NULL,
	[add_by] [varchar](max) NULL,
	[add_on] [datetime] NULL,
	[edit_by] [varchar](max) NULL,
	[edit_on] [datetime] NULL,
 CONSTRAINT [PK_flag_pic] PRIMARY KEY CLUSTERED 
(
	[id] ASC
)WITH (PAD_INDEX  = OFF, STATISTICS_NORECOMPUTE  = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS  = ON, ALLOW_PAGE_LOCKS  = ON) ON [PRIMARY]
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]

GO

SET ANSI_PADDING OFF
GO



USE [working]
GO

/****** Object:  Table [dbo].[flag_name]    Script Date: 09/30/2021 15:53:51 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

SET ANSI_PADDING ON
GO

CREATE TABLE [dbo].[flag_name](
	[id] [int] IDENTITY(1,1) NOT NULL,
	[name] [varchar](max) NULL,
	[stat] [varchar](50) NULL,
	[add_by] [varchar](max) NULL,
	[add_on] [datetime] NULL,
	[edit_by] [varchar](max) NULL,
	[edit_on] [datetime] NULL,
 CONSTRAINT [PK_flag_name] PRIMARY KEY CLUSTERED 
(
	[id] ASC
)WITH (PAD_INDEX  = OFF, STATISTICS_NORECOMPUTE  = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS  = ON, ALLOW_PAGE_LOCKS  = ON) ON [PRIMARY]
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]

GO

SET ANSI_PADDING OFF
GO


USE [working]
GO

/****** Object:  Table [dbo].[flag_endorsement]    Script Date: 09/30/2021 15:54:19 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

SET ANSI_PADDING ON
GO

CREATE TABLE [dbo].[flag_endorsement](
	[id] [int] IDENTITY(1,1) NOT NULL,
	[name] [varchar](max) NULL,
	[stat] [varchar](50) NULL,
	[add_by] [varchar](max) NULL,
	[add_on] [datetime] NULL,
	[edit_by] [varchar](max) NULL,
	[edit_on] [datetime] NULL,
 CONSTRAINT [PK_flag_endorsement] PRIMARY KEY CLUSTERED 
(
	[id] ASC
)WITH (PAD_INDEX  = OFF, STATISTICS_NORECOMPUTE  = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS  = ON, ALLOW_PAGE_LOCKS  = ON) ON [PRIMARY]
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]

GO

SET ANSI_PADDING OFF
GO



define("FSE","working.dbo.flag_state");
define("FLAG","working.dbo.flag_name");
define("PIC","working.dbo.flag_pic");
define("ENDORSEMENT","working.dbo.flag_endorsement");
