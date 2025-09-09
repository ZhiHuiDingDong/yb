<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return array(
            0 =>
            array(
                'id' => 1,
                'data' => '{"kfAppID":"wx82eaa5096556571c","kfAppSecret":"eca8403e70e49871e9b66861cea98e47","msgTokan":"MFg89C4EI77Xz7CWkr6GwaHxvljsSBdu","msgAppSecret":"AsbqImqJFdW3Cb15RUoaO7txtM8OKoULX4SspB8nw9e","authorizationUrl":null,"messageUrl":null,"kfMiniID":"wx0d1797247cbbed6d","kfMiniAppSecret":"-----BEGIN RSA PRIVATE KEY-----\\nMIIEowIBAAKCAQEAxnPSDf/NCv3KRS0Ye0s10XblbehlJgg3l1/pNUyMkqfOlTW2\\ncLM0L46eEqJAgqULY4twGIVfxi3XiEEeTfCZTrVvSmq/Tc4D3gp/JFD9x6X6qhe7\\nhDAHC+FiIAahtysIKfWSsqrpo91jMNTa3cgLiGXfBDPiBnDlwEPdCseKcpQ6BliI\\n7aVcZJybM/mBTaAu5cG0ZV5o7aascOZwTFijJwFHjuGFGog7tEji/mmfp2s9AWQJ\\n2TiuDoTu099RTvm/JyYTB6+v6bxJUXs2ZjPeCsGPxr5szGnwp7tC3roB0zGjGdsA\\n/OFmW1Of4SNV52zBp9vc78F8hhr9/n7eOdy6gQIDAQABAoIBAApfz6FPuAZVEhff\\nraH0YpHap0/BkFgWoeFV8DkLEWYxQ4llT25Az/+UcwsCVGEAA8Jmbau6fTE9AEFt\\nNgpZA4qrzW+UeP+2P1mCLvdVDI89TAdMSk80u4mRdLG75wROSZT3831HlgMs9Zx9\\n5Bsn9AJjYO81TyGLEVeltI51s/UdVwG65vqtvZrJzuaNoLKjp+jxpDKHqg++5ffs\\n+Sjijq4eEZ5i9PwdEPDpKHvkOzfQN+h6XRDZBWBr23Rh6J1KLIdUhNS1sOBI2A6A\\njj18YDEVk0BHPPuYLE4UwBAeHkGQ0fWYDqN061lH77+CXBICe5WlXVnlBD/otRa/\\nYy3qPikCgYEA5IYbHv+TNrGVkV46VzX1PJeOLM0SPH26acPiXglS1JgC2OFejjR0\\ngp0RoP4JmJRgNgQjBvhftB/QPYvlIoHXZivgbp33ja4QPsmNFT12xewPIDYeLGHu\\nnF+h7/chKjZqN+kLJNROIQZTMnzmP55xzOwQTVojqdKOcshIvkXmw2MCgYEA3lAg\\nEcnZ70L8v/teFLOpj3or+NyavNh2hNGPRfsC2bdwB9NHO7aMsetFgBeimO4F0UlN\\nJoFYb7yy6I7cquahY8dWEbcXz0rvtuPxXKKj3K5U25/7d/KKSAIUYaKKKy0QFa1M\\neufmAN7+QhgDbrqqu+9IbDiiS67YPPFuUl5CecsCgYByxrhQdWTnD4JjpMQAkWU+\\nrZAHCGikYTGDdZL4UA5+IGstquPm4Im0IFd+WJlRPRSljKZbFdxbh677eov3LOeW\\ntWrfpA915XrbTjfB90D0X3+pWgUFnZpOh+m5sJHDtdjbg/zI3qjvBVI8BWdPhLD7\\nj4UQlLlczhglplqC1nD0qQKBgQCToKGrLl+KgvFUi5fuJ2Bx5q9MkzIuNZB+oqqB\\nzi4WZbn/eE3VWWQUwidk6E0RQP6b/BE/gKU5jhVAWZ4v3vdNSxHcsbkd7qVAzh15\\nZodqBFpVfed/v5AUQU1HiKg4A7SqsGoZM+WIrowpV8jvvwWhx0RQmUss9u6hibG5\\nAN8kAQKBgEj/fDltbwFKTevnSOA6AR/hORQrm7L/rijPcrgEI2J674xV2nfZmwbF\\n2Ho0yGOyuUqIIcGaIR0a74OWNoHFB17WDFqqLm+4R9L+Pk93BVNtIbOfFqJ7TxU6\\nXQXB1IGyC9f1BwTWgTOXmZfeRF33OXJX03kFV9GqLpHHoE5fjEJg\\n-----END RSA PRIVATE KEY-----","kfMiniName":"汇点单惠淘","ident":"openWechat","identName":"微信扫码登录"}',
                'uniacid' => 0,
                'ident' => 'openWechat',
                'identName' => '微信扫码登录',
                'created_at' => '2023-04-07 10:41:27',
                'updated_at' => '2023-04-07 10:41:27',
                'deleted_at' => NULL,
            ),
            1 =>
            array(
                'id' => 2,
                'data' => '{"site_logo":null,"site_image":null,"business_image":null,"site_title":"汇点单餐饮V3业务端","site_tips":"汇点单餐饮V3业务端","site_bg":null,"model":"defaut","ywModel":"defaut","desc":null,"navList":[{"state":0,"name":null,"link":null,"linkPre":1},{"state":0,"name":null,"link":null,"linkPre":1},{"state":0,"name":null,"link":null,"linkPre":1}],"managementName":"汇点单餐饮V3管理端","ident":"site","identName":"站点配置"}',
                'uniacid' => 0,
                'ident' => 'site',
                'identName' => '站点配置',
                'created_at' => '2023-04-07 10:41:54',
                'updated_at' => '2023-04-08 09:20:22',
                'deleted_at' => NULL,
            ),
            2 =>
            array(
                'id' => 3,
                'data' => '{"picType":["jpeg","jpg","png","gif"],"picSize":"10240","picCompression":"2","musicType":["mp3"],"musicSize":"20480","videoType":["mp4"],"videoSize":"10240","ident":"attachmentSettings","identName":"附件设置"}',
                'uniacid' => 0,
                'ident' => 'attachmentSettings',
                'identName' => '附件设置',
                'created_at' => '2023-04-07 11:00:34',
                'updated_at' => '2023-04-07 11:00:34',
                'deleted_at' => NULL,
            ),
            3 =>
            array(
                'id' => 4,
                'data' => '{"type":3,"access_key":null,"access_secret":null,"sign_name":null,"phone":null,"login_template_code":null,"register_template_code":null,"forgot_template_code":null,"endTime_template_code":null,"appid":null,"appkey":null,"smsSign":null,"qcloud_login_template_code":null,"qcloud_register_template_code":null,"qcloud_forgot_template_code":null,"qcloud_endTime_template_code":null,"qcloud_phone":null,"ident":"sms","identName":"短信设置"}',
                'uniacid' => 0,
                'ident' => 'sms',
                'identName' => '短信设置',
                'created_at' => '2023-04-07 11:00:59',
                'updated_at' => '2023-04-07 11:00:59',
                'deleted_at' => NULL,
            ),
            4 =>
            array(
                'id' => 5,
                'data' => '{"type":0,"qn_accesskey":null,"qn_secret":null,"qn_bucket":null,"qn_endpoint":null,"qn_url":null,"aliyuncs_accesskey":null,"aliyuncs_secret":null,"aliyuncs_endpoint":null,"aliyuncs_bucket":null,"aliyuncs_customurl":null,"aliyuncs_url":null,"xplqcloud_appid":null,"xplqcloud_secretid":null,"xplqcloud_secretkey":null,"xplqcloud_bucket":null,"xplqcloud_endpoint":null,"xplqcloud_url":null,"ftpSsl":"2","ftpid":null,"ftpPort":"21","ftpUser":null,"ftpPass":null,"ftpPasv":"2","ftpFile":null,"ftpDomain":null,"ftpTimeOut":"0","ident":"storage","identName":"远程附件"}',
                'uniacid' => 0,
                'ident' => 'storage',
                'identName' => '远程附件',
                'created_at' => '2023-04-07 11:01:03',
                'updated_at' => '2023-04-07 11:01:03',
                'deleted_at' => NULL,
            ),
            5 =>
            array(
                'id' => 6,
                'data' => '{"fbstate":0,"sxfState":0,"alipay":"2","appId":null,"applyPrivateKey":null,"appPublicCert":null,"alipayKey":null,"publicKey":null,"privateKey":null,"wechat":"2","wechatAppId":null,"mch_id":null,"key":null,"serviceKey":null,"serial_no":null,"wechatPublicKey":null,"wechatPrivateKey":null,"ident":"payConfig","identName":"支付设置"}',
                'uniacid' => 0,
                'ident' => 'payConfig',
                'identName' => '支付设置',
                'created_at' => '2023-04-07 11:01:05',
                'updated_at' => '2023-04-07 11:01:05',
                'deleted_at' => NULL,
            ),
            6 =>
            array(
                'id' => 7,
                'data' => '{"approach":"2","register_meal_switch":null,"createStoreNum":"1","audit":"2","registerWay":"1","service":"2","way":[1],"singlePoint":"2","graphicsCode":"1","content":null,"ident":"userSettings","identName":"用户设置"}',
                'uniacid' => 0,
                'ident' => 'userSettings',
                'identName' => '用户设置',
                'created_at' => '2023-04-07 11:16:00',
                'updated_at' => '2023-04-08 09:21:12',
                'deleted_at' => NULL,
            ),
            7 =>
            array(
                'id' => 8,
                'data' => '{"auditState":0,"agreementState":0,"mobile":null,"agreement":"<p><br></p>","ident":"storeSetting","identName":"店铺设置"}',
                'uniacid' => 0,
                'ident' => 'storeSetting',
                'identName' => '店铺设置',
                'created_at' => '2023-04-08 09:20:57',
                'updated_at' => '2023-04-08 09:21:06',
                'deleted_at' => NULL,
            ),
            8 =>
            array(
                'id' => 9,
                'data' => '{"myDefault":1,"mkDefault":1,"AppKey":null,"AppSecret":null,"orgId":null,"custom_icon1":null,"custom_icon2":null,"fbstate":0,"sxfState":1,"appId":"麦芽田聚合配送","appId2":"码科配送","applyPrivateKey":null,"appPublicCert":null,"ident":"deliverySetting","identName":"配送设置"}',
                'uniacid' => 0,
                'ident' => 'deliverySetting',
                'identName' => '配送设置',
                'created_at' => '2023-04-08 09:21:23',
                'updated_at' => '2023-04-08 09:22:00',
                'deleted_at' => NULL,
            ),
        );
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return static
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
