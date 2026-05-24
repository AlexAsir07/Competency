USE [FeedBack1]
GO

/****** Object:  Table [dbo].[rst_detail]    Script Date: 10/14/2021 17:24:16 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

SET ANSI_PADDING ON
GO

CREATE TABLE [dbo].[rst_detail](
	[id] [int] IDENTITY(1,1) NOT NULL,
	[p_id] [int] NOT NULL,
	[val] [int] NULL,
	[remarks] [varchar](max) NULL,
	[add_by] [varchar](max) NULL,
	[add_on] [datetime] NULL,
	[m_on] [datetime] NULL,
	[stat] [varchar](1) NULL,
	[typ_id] [varchar](1) NULL,
PRIMARY KEY CLUSTERED 
(
	[id] ASC
)WITH (PAD_INDEX  = OFF, STATISTICS_NORECOMPUTE  = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS  = ON, ALLOW_PAGE_LOCKS  = ON) ON [PRIMARY]
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]

GO

SET ANSI_PADDING OFF
GO

ALTER TABLE [dbo].[rst_detail]  WITH CHECK ADD FOREIGN KEY([p_id])
REFERENCES [dbo].[base_detail] ([id])
GO


USE [FeedBack1]
GO

/****** Object:  Table [dbo].[user_main]    Script Date: 10/14/2021 17:24:22 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

SET ANSI_PADDING ON
GO

CREATE TABLE [dbo].[user_main](
	[id] [int] IDENTITY(1,1) NOT NULL,
	[p_id] [int] NOT NULL,
	[u_id] [int] NOT NULL,
	[typ] [varchar](max) NULL
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY]

GO

SET ANSI_PADDING OFF
GO


